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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama Produk/Barang
            $table->string('sku')->nullable()->unique(); // SKU (Stock Keeping Unit), opsional tapi sangat direkomendasikan
            $table->integer('quantity'); // Jumlah Stok Saat Ini
            $table->decimal('price', 15, 2); // Harga Pokok/Beli per unit
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};