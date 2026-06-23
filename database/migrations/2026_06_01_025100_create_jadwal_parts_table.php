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
        Schema::create('jadwal_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jemaat_id')->constrained('jemaats')->onDelete('cascade');
            $table->foreignId('pelayan_firman_id')->constrained('pelayan_firmans');
            $table->foreignId('pendamping_id')->constrained('pendampings');
            $table->date('tanggal');
            $table->enum('hari',['Selasa','Rabu','Kamis']);
            $table->enum('status',['terjadwal','selesai'])->default('terjadwal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_parts');
    }
};
