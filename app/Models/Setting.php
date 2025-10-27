<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasLocalization;

class Setting extends Model
{
     use HasFactory;

    protected $fillable = [
        'site_name_ar',
        'site_name_en',
        'email',
        'phone',
        'address_ar',
        'address_en',
        'facebook',
        'instagram',
        'linkedin',
        'twitter',
        'whatsapp'
    ];
}
