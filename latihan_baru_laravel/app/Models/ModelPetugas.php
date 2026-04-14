<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelPetugas extends Model {
    protected $table = 'tbl_petugas';
    protected $primaryKey = 'id_petugas';
    protected $fillable = ['nama_petugas','username','password','level'];
}
