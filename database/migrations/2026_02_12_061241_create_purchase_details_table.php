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
        // Detail pembelian (stok masuk)
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            $table->string('batch_number')->nullable(); // Nomor batch untuk tracking
            $table->integer('jumlah');
            $table->integer('stok_tersisa')->default(0); // Stok yang tersisa dari batch ini
            $table->decimal('harga_beli_per_satuan', 15, 2);
            $table->decimal('total_harga', 15, 2);
            $table->date('tgl_kadaluarsa')->nullable(); // Expiry date untuk FEFO
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
