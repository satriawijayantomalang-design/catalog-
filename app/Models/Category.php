<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    // Mengizinkan kolom diisi data
    protected $fillable = ['name', 'slug', 'status'];

    // Membuat slug otomatis dari nama kategori sebelum disimpan ke database
    protected static function booted()
    {
        static::saving(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    // Hubungan Relasi ke Produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}