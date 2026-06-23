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
        Schema::create('profil_gerejas', function (Blueprint $table) {

            $table->id();

            $table->string('nama_gereja');

            $table->text('alamat')->nullable();

            $table->longText('sejarah');

            $table->longText('visi');

            $table->longText('misi');

            $table->string('foto_gereja')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_gerejas');
    }
};