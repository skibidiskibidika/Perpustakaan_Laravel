<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelPinjam extends Model {
    protected $table = 'tbl_pinjam';
    protected $primaryKey = 'idpinjam';
    protected $fillable = ['idsiswa','idpetugas','waktupinjam'];

    public function relasi_siswa() {
        return $this->belongsTo(ModelSiswa::class, 'idsiswa', 'id_siswa');
    }
    public function relasi_petugas() {
        return $this->belongsTo(ModelPetugas::class, 'idpetugas', 'id_petugas');
    }
    public function relasi_pinjamdetail() {
        return $this->hasMany(ModelPinjamDetail::class, 'idpinjam', 'idpinjam');
    }
}
