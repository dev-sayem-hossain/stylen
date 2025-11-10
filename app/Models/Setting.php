<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_email',
        'site_logo',
        'site_favicon',
        'site_phone',
        'site_address',
        'site_worktime',
        'meta_pixel_code',
        'gtm_code',
        'site_description',
        'site_keywords',
    ];

   
}
