FROM nginx:1.28-alpine

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache shadow \
    && groupmod -o -g ${GID} nginx \
    && usermod -o -u ${UID} -g ${GID} nginx \
    && apk del shadow

