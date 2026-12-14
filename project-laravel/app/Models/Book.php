<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar kolom bisa diisi data (Mass Assignment)
    protected $fillable = [
        'title', 
        'author', 
        'price', 
        'stock', 
        'description', 
        'image_url'
    ];
}