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
        Schema::create('rumah_sakits', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat');
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('no_telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('kontak_darurat')->nullable();
            $table->enum('status', ['Aktif', 'Renovasi', 'Ditutup'])->default('Aktif');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('rumah_sakits');
    }
};
