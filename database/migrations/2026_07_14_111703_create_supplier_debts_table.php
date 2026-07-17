<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_debts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->decimal('total_amount', 15, 2); // Total Tagihan PO
            $table->decimal('paid_amount', 15, 2)->default(0); // Yang sudah dibayar
            $table->date('due_date'); // Tanggal Jatuh Tempo
            $table->string('status')->default('Belum Bayar'); // Belum Bayar, Jatuh Tempo, Lunas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_debts');
    }
};