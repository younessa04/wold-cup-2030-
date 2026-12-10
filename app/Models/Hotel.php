<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city_name',
        'latitude',
        'longitude',
        'description',
        'image',
    ];
    protected $table = 'hotels';
    
    
}
