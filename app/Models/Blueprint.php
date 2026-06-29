<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blueprint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'ton',
        'max_hashtags',
        'max_caracteres',
    ];
}