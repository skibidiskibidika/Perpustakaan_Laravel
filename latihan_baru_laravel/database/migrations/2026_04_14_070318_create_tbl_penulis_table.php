<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_penulis', function (Blueprint $table) {
            $table->id('id_penulis');
            $table->string('nama_penulis', 100);
            $table->string('no_telp', 20)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_penulis');
    }
};
