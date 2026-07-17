<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            
            // MENYATUKAN RELASI: Menghubungkan ke tabel categories secara resmi
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            
            $table->decimal('price', 15, 2);
            $table->integer('stock');
            
            // Relasi ke tabel gudang
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            
            $table->softDeletes(); // Fitur Tong Sampah
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};