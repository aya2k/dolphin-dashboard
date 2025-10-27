<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasLocalization;

class Review extends Model
{
    use HasFactory ;

    protected $fillable = [
        'review_ar',
        'review_en',
        'user_name',
        'user_job',
        'user_image',
        'is_active',
        'rate',
    ];
}
