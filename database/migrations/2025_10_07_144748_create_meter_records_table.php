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
        Schema::create('meter_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->integer('awal');
            $table->integer('akhir');
            $table->integer('volume')->nullable(); // otomatis dari akhir-awal
            $table->integer('tagihan')->nullable(); // otomatis dihitung
            $table->string('foto')->nullable(); // path ke foto
            $table->string('status')->default('Belum Lunas');
            $table->string('petugas')->nullable();
            $table->date('tanggal_cater')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meter_records');
    }
};
