<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id(); // ini otomatis jadi "no"
            $table->string('foto')->nullable(); // simpan nama file foto
            $table->string('no_anggota')->unique();
            $table->string('nama_lengkap');
            $table->string('pekerjaan_instansi');
            $table->text('alamat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
