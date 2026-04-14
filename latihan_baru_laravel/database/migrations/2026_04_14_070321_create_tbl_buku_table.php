<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_buku', function (Blueprint $table) {
            $table->id('id_buku');
            $table->string('kodebuku', 20)->unique();
            $table->string('judul', 200);
            $table->integer('stok')->default(0);
            $table->unsignedBigInteger('id_penulis');
            $table->unsignedBigInteger('id_penerbit');
            $table->foreign('id_penulis')->references('id_penulis')->on('tbl_penulis');
            $table->foreign('id_penerbit')->references('id_penerbit')->on('tbl_penerbit');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_buku');
    }
};
