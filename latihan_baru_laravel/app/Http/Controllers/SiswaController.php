<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelSiswa;

class SiswaController extends Controller {
    public function index() {
        $datasiswa = ModelSiswa::all();
        return view('siswa.index', compact('datasiswa'));
    }
    public function create() {
        return view('siswa.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nis'    => 'required|unique:tbl_siswa,nis',
            'nama'   => 'required',
            'kelas'  => 'required',
        ]);
        ModelSiswa::create($request->only(['nis','nama','kelas','alamat','hp']));
        return redirect('/siswa')->with('sukses', 'Data berhasil ditambahkan!');
    }
    public function edit($id) {
        $siswa = ModelSiswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }
    public function update(Request $request, $id) {
        $request->validate([
            'nis'   => 'required|unique:tbl_siswa,nis,'.$id.',id_siswa',
            'nama'  => 'required',
            'kelas' => 'required',
        ]);
        ModelSiswa::findOrFail($id)->update($request->only(['nis','nama','kelas','alamat','hp']));
        return redirect('/siswa')->with('sukses', 'Data berhasil diupdate!');
    }
    public function destroy($id) {
        ModelSiswa::findOrFail($id)->delete();
        return redirect('/siswa')->with('sukses', 'Data berhasil dihapus!');
    }
}
