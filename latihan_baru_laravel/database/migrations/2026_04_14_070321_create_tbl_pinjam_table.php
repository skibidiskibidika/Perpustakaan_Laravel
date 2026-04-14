<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_pinjam', function (Blueprint $table) {
            $table->id('idpinjam');
            $table->unsignedBigInteger('idsiswa');
            $table->unsignedBigInteger('idpetugas');
            $table->datetime('waktupinjam');
            $table->foreign('idsiswa')->references('id_siswa')->on('tbl_siswa');
            $table->foreign('idpetugas')->references('id_petugas')->on('tbl_petugas');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_pinjam');
    }
};
