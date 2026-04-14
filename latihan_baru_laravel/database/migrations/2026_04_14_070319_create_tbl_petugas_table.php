<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tbl_petugas', function (Blueprint $table) {
            $table->id('id_petugas');
            $table->string('nama_petugas', 100);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('level', ['admin', 'petugas'])->default('petugas');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tbl_petugas');
    }
};
