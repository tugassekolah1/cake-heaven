<?php

namespace App\Models; // <-- Pastikan ini bener-bener "App\Models"

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Tambahin ini biar bisa simpan data lewat Filament
    protected $fillable = ['name', 'price', 'image']; 
}