<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'location', 'Manager', 'status'];

    // Satu gudang bisa menampung banyak produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}