<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ModelPenerbit;

class PenerbitController extends Controller {
    public function index() {
        $datapenerbit = ModelPenerbit::all();
        return view('penerbit.index', compact('datapenerbit'));
    }
    public function create() {
        return view('penerbit.create');
    }
    public function store(Request $request) {
        $request->validate(['nama_penerbit' => 'required']);
        ModelPenerbit::create($request->only(['nama_penerbit','alamat','telp']));
        return redirect('/penerbit')->with('sukses', 'Data berhasil ditambahkan!');
    }
    public function edit($id) {
        $penerbit = ModelPenerbit::findOrFail($id);
        return view('penerbit.edit', compact('penerbit'));
    }
    public function update(Request $request, $id) {
        ModelPenerbit::findOrFail($id)->update($request->only(['nama_penerbit','alamat','telp']));
        return redirect('/penerbit')->with('sukses', 'Data berhasil diupdate!');
    }
    public function destroy($id) {
        ModelPenerbit::findOrFail($id)->delete();
        return redirect('/penerbit')->with('sukses', 'Data berhasil dihapus!');
    }
}
