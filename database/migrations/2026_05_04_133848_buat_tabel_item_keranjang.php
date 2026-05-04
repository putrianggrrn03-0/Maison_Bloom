<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
          Schema::create('item_keranjang', function (Blueprint $table) {
        $table->id();
        $table->foreignId('keranjang_id')->constrained('keranjang')->onDelete('cascade');
        $table->foreignId('products_id')->constrained('products')->onDelete('cascade');
        $table->integer('jumlah');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
