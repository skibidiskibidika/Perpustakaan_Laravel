<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_pinjam_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idpinjam');
            $table->unsignedBigInteger('idbuku');
            $table->foreign('idpinjam')->references('idpinjam')->on('tbl_pinjam');
            $table->foreign('idbuku')->references('id_buku')->on('tbl_buku');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_pinjam_detail');
    }
};
