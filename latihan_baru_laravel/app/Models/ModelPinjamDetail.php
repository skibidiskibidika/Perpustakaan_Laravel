<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelPinjamDetail extends Model {
    protected $table = 'tbl_pinjam_detail';
    protected $fillable = ['idpinjam','idbuku'];

    public function relasi_buku() {
        return $this->belongsTo(ModelBuku::class, 'idbuku', 'id_buku');
    }
}
