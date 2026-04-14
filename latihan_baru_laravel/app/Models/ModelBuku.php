<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelBuku extends Model {
    protected $table = 'tbl_buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = ['kodebuku','judul','stok','id_penulis','id_penerbit'];

    public function penulis() {
        return $this->belongsTo(ModelPenulis::class, 'id_penulis', 'id_penulis');
    }
    public function penerbit() {
        return $this->belongsTo(ModelPenerbit::class, 'id_penerbit', 'id_penerbit');
    }
}
