<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    // Tambahkan baris ini
   protected $fillable = [
    'name',
    'description',
    'price',
    'image',
    'is_available',
];

    // ... kode lainnya
}