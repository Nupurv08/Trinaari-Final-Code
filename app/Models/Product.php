<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Yeh line sabse important hai
    protected $table = 'sarees_1'; 

    protected $fillable = ['name', 'category', 'price', 'image', 'description'];
    
    public $timestamps = false; 
}