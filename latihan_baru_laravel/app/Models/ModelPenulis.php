<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelPenulis extends Model {
    protected $table = 'tbl_penulis';
    protected $primaryKey = 'id_penulis';
    protected $fillable = ['nama_penulis','no_telp'];
}
