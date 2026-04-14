<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_penerbit', function (Blueprint $table) {
            $table->id('id_penerbit');
            $table->string('nama_penerbit', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('telp', 20)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_penerbit');
    }
};
