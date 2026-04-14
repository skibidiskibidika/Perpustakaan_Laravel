<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelBuku;
use App\Models\ModelPenulis;
use App\Models\ModelPenerbit;

class BukuController extends Controller {
    public function index() {
        $buku = ModelBuku::with(['penulis','penerbit'])->get();
        return view('buku.index', compact('buku'));
    }
    public function create() {
        $penulis  = ModelPenulis::all();
        $penerbit = ModelPenerbit::all();
        return view('buku.create', compact('penulis','penerbit'));
    }
    public function store(Request $request) {
        $request->validate([
            'kodebuku'    => 'required|unique:tbl_buku,kodebuku',
            'judul'       => 'required',
            'stok'        => 'required|integer',
            'id_penulis'  => 'required',
            'id_penerbit' => 'required',
        ]);
        ModelBuku::create($request->only(['kodebuku','judul','stok','id_penulis','id_penerbit']));
        return redirect('/buku')->with('sukses', 'Data berhasil ditambahkan!');
    }
    public function edit($id) {
        $buku     = ModelBuku::findOrFail($id);
        $penulis  = ModelPenulis::all();
        $penerbit = ModelPenerbit::all();
        return view('buku.edit', compact('buku','penulis','penerbit'));
    }
    public function update(Request $request, $id) {
        ModelBuku::findOrFail($id)->update($request->only(['kodebuku','judul','stok','id_penulis','id_penerbit']));
        return redirect('/buku')->with('sukses', 'Data berhasil diupdate!');
    }
    public function destroy($id) {
        ModelBuku::findOrFail($id)->delete();
        return redirect('/buku')->with('sukses', 'Data berhasil dihapus!');
    }
}
