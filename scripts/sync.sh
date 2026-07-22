#!/usr/bin/env bash

set -Eeuo pipefail
cd "$(dirname "$0")/.."

REMOTE_HOST="${REMOTE_HOST:-stylnash.ftp.tools}"
REMOTE_USER="${REMOTE_USER:-stylnash}"
REMOTE_PATH="${REMOTE_PATH:-lamastravels.in.ua/vtishno}"

for command in docker rsync ssh; do
    if ! command -v "$command" >/dev/null 2>&1; then
        echo "Required command is missing: $command" >&2
        exit 1
    fi
done

REMOTE_PORT="${REMOTE_PORT:-22}"

if [[ ! "$REMOTE_PORT" =~ ^[0-9]+$ ]]; then
    echo "REMOTE_PORT must be a number." >&2
    exit 1
fi

if [[ "$REMOTE_PATH" == "/" || "$REMOTE_PATH" == "." || "$REMOTE_PATH" == "~" ]]; then
    echo "Refusing to use unsafe REMOTE_PATH: $REMOTE_PATH" >&2
    exit 1
fi

ssh_options=(-p "$REMOTE_PORT")
if [[ -n "${REMOTE_IDENTITY_FILE:-}" ]]; then
    ssh_options+=(-i "$REMOTE_IDENTITY_FILE")
fi

remote="${REMOTE_USER}@${REMOTE_HOST}"
printf -v rsync_ssh '%q ' ssh "${ssh_options[@]}"
rsync_ssh="${rsync_ssh% }"
printf -v remote_path '%q' "${REMOTE_PATH%/}"

mkdir -p .local/backups storage/app/public
timestamp="$(date +%Y%m%d-%H%M%S)"
dump=".local/backups/production-$timestamp.sql"
remote_dump="storage/app/production-sync-$timestamp.sql"
printf -v quoted_remote_dump '%q' "$remote_dump"
local_was_stopped=0
remote_dump_created=0

cleanup() {
    if [[ "$remote_dump_created" -eq 1 ]]; then
        ssh "${ssh_options[@]}" "$remote" \
            "cd $remote_path && rm -f $quoted_remote_dump" >/dev/null 2>&1 || true
    fi

    if [[ "$local_was_stopped" -eq 1 ]]; then
        docker compose up -d app nginx >/dev/null || true
    fi
}
trap cleanup EXIT

echo "Checking production ..."
ssh "${ssh_options[@]}" "$remote" \
    "test -f $remote_path/artisan && test -f $remote_path/.env"

echo "Creating a temporary database dump on production ..."
remote_dump_created=1
ssh "${ssh_options[@]}" "$remote" \
    "cd $remote_path && DB_HOST=\"\$(php artisan tinker --execute='echo config(\"database.connections.\".config(\"database.default\").\".host\");')\" && DB_PORT=\"\$(php artisan tinker --execute='echo config(\"database.connections.\".config(\"database.default\").\".port\");')\" && DB_USERNAME=\"\$(php artisan tinker --execute='echo config(\"database.connections.\".config(\"database.default\").\".username\");')\" && DB_PASSWORD=\"\$(php artisan tinker --execute='echo config(\"database.connections.\".config(\"database.default\").\".password\");')\" && DB_DATABASE=\"\$(php artisan tinker --execute='echo config(\"database.connections.\".config(\"database.default\").\".database\");')\" && MYSQL_PWD=\"\$DB_PASSWORD\" mysqldump --single-transaction --quick --skip-lock-tables --no-tablespaces --add-drop-table --triggers --default-character-set=utf8mb4 --host=\"\$DB_HOST\" --port=\"\${DB_PORT:-3306}\" --user=\"\$DB_USERNAME\" \"\$DB_DATABASE\" > $quoted_remote_dump"

echo "Downloading the database dump to $dump ..."
rsync -az -e "$rsync_ssh" \
    "$remote:${REMOTE_PATH%/}/$remote_dump" \
    "$dump"

echo "Removing the temporary production dump ..."
ssh "${ssh_options[@]}" "$remote" \
    "cd $remote_path && rm -f $quoted_remote_dump"
remote_dump_created=0

if [[ ! -s "$dump" ]]; then
    echo "Downloaded database dump is empty." >&2
    exit 1
fi

echo "Downloading production uploads ..."
rsync -az --human-readable --info=progress2 \
    -e "$rsync_ssh" \
    "$remote:${REMOTE_PATH%/}/storage/app/public/" \
    storage/app/public/

echo "Stopping the local application and importing the database ..."
docker compose stop app nginx >/dev/null 2>&1 || true
local_was_stopped=1
docker compose up -d mysql

for attempt in {1..30}; do
    if docker compose exec -T mysql sh -c 'mysqladmin ping --silent --user="$MYSQL_USER" --password="$MYSQL_PASSWORD"' >/dev/null 2>&1; then
        break
    fi
    if [[ "$attempt" -eq 30 ]]; then
        echo "The local MySQL container did not become ready." >&2
        exit 1
    fi
    sleep 1
done

docker compose exec -T mysql sh -c \
    'exec mysql --user="$MYSQL_USER" --password="$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < "$dump"

docker compose up -d app nginx
local_was_stopped=0
docker compose exec -T app php artisan storage:link --force
docker compose exec -T app php artisan optimize:clear
trap - EXIT

echo "Production data synchronized."
echo "Database backup: $dump"
echo "Uploads: storage/app/public"
