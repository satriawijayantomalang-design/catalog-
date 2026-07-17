<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Kode Supplier (SUP-001)
            $table->string('company_name'); // Nama Perusahaan
            $table->string('contact_person'); // Nama Orang
            $table->string('phone');
            $table->string('email');
            $table->string('city');
            $table->integer('terms'); // Tempo pembayaran (hari)
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};