<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelPinjam;
use App\Models\ModelPinjamDetail;
use App\Models\ModelSiswa;
use App\Models\ModelPetugas;
use App\Models\ModelBuku;

class PinjamController extends Controller {
    public function index() {
        $datapinjam = ModelPinjam::with(['relasi_siswa','relasi_petugas','relasi_pinjamdetail.relasi_buku'])->get();
        return view('pinjam.index', compact('datapinjam'));
    }
    public function create() {
        $siswa   = ModelSiswa::all();
        $petugas = ModelPetugas::all();
        $buku    = ModelBuku::all();
        return view('pinjam.create', compact('siswa','petugas','buku'));
    }
    public function store(Request $request) {
        $request->validate([
            'idsiswa'   => 'required',
            'idpetugas' => 'required',
            'buku_id'   => 'required|array',
        ]);
        $pinjam = ModelPinjam::create([
            'idsiswa'     => $request->idsiswa,
            'idpetugas'   => $request->idpetugas,
            'waktupinjam' => now(),
        ]);
        foreach ($request->buku_id as $idbuku) {
            ModelPinjamDetail::create([
                'idpinjam' => $pinjam->idpinjam,
                'idbuku'   => $idbuku,
            ]);
        }
        return redirect('/pinjam')->with('sukses', 'Data berhasil ditambahkan!');
    }
}
