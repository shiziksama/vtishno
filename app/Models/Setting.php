<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const HOME_HERO_IMAGE = 'home.hero_image';

    public $timestamps = false;

    protected $guarded = [];
}
