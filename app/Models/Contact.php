<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'profile_img',
        'additional_doc',
        'additional_field_name',
        'additional_field_value',
        'added_by',
        'created_at',
        'updated_at',
    ];

}
