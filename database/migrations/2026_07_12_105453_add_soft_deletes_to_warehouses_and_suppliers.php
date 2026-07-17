<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $col) {
            $col->softDeletes();
        });
        Schema::table('suppliers', function (Blueprint $col) {
            $col->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $col) {
            $col->dropSoftDeletes();
        });
        Schema::table('suppliers', function (Blueprint $col) {
            $col->dropSoftDeletes();
        });
    }
};