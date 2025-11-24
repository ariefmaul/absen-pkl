<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->string('nama');
            $table->string('instansi');
            $table->unsignedBigInteger('rfid')->unique();  // ← perbaikan
            $table->timestamps();
        });

        Schema::create('tbl_absen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rfid');             // tipe harus sama
            $table->timestamp('waktu_masuk')->nullable();
            $table->timestamp('waktu_keluar')->nullable();
            $table->timestamps();

            // foreign key rfid mengarah ke tbl_siswa(rfid)
            $table->foreign('rfid')
                ->references('rfid')
                ->on('tbl_siswa')
                ->onDelete('cascade');
        });

        Schema::create('tbl_pengaturan_absen', function (Blueprint $table) {
            $table->id();
            $table->time('waktu_masuk');
            $table->time('waktu_keluar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_absen');
        Schema::dropIfExists('tbl_siswa');
        Schema::dropIfExists('tbl_pengaturan_absen');
    }
};
