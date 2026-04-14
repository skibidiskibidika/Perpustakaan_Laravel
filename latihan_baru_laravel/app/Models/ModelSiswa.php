<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelSiswa extends Model {
    protected $table = 'tbl_siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['nis','nama','kelas','alamat','hp'];
}
