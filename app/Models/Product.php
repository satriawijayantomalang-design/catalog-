<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    // Tambahkan 'min_stock' dan 'unit'
    protected $fillable = ['sku', 'name', 'category', 'stock', 'min_stock', 'unit', 'price', 'supplier_id', 'warehouse_id'];

    // Relasi balik: Satu produk dimiliki oleh satu Gudang
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    // RELASI BARU: Satu produk dimiliki oleh satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}