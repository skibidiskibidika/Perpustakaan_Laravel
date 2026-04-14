<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelPenulis;

class PenulisController extends Controller {
    public function index() {
        $penulis = ModelPenulis::all();
        return view('penulis.index', compact('penulis'));
    }
    public function create() {
        return view('penulis.create');
    }
    public function store(Request $request) {
        $request->validate(['nama_penulis' => 'required']);
        ModelPenulis::create($request->only(['nama_penulis','no_telp']));
        return redirect('/penulis')->with('sukses', 'Data berhasil ditambahkan!');
    }
    public function edit($id) {
        $penulis = ModelPenulis::findOrFail($id);
        return view('penulis.edit', compact('penulis'));
    }
    public function update(Request $request, $id) {
        ModelPenulis::findOrFail($id)->update($request->only(['nama_penulis','no_telp']));
        return redirect('/penulis')->with('sukses', 'Data berhasil diupdate!');
    }
    public function destroy($id) {
        ModelPenulis::findOrFail($id)->delete();
        return redirect('/penulis')->with('sukses', 'Data berhasil dihapus!');
    }
}
