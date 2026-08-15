<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSectionPublish extends Model
{
    protected $fillable = [
        'hero_section',
        'category_show_home',
        'hotdeal_show_home',
        'review_show_home',
        'mobilenav_show_home',
    ];
}
