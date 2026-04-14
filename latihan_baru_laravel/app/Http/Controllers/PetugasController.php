<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelPetugas;

class PetugasController extends Controller {
    public function index() {
        $datapetugas = ModelPetugas::all();
        return view('petugas.index', compact('datapetugas'));
    }
    public function create() {
        return view('petugas.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nama_petugas' => 'required',
            'username'     => 'required|unique:tbl_petugas',
            'password'     => 'required',
            'level'        => 'required',
        ]);
        ModelPetugas::create([
            'nama_petugas' => $request->nama_petugas,
            'username'     => $request->username,
            'password'     => bcrypt($request->password),
            'level'        => $request->level,
        ]);
        return redirect('/petugas')->with('sukses', 'Data berhasil ditambahkan!');
    }
}
