<?php
namespace App\Http\Controllers;
use App\Models\ModelSiswa;
use App\Models\ModelBuku;
use App\Models\ModelPetugas;

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'totalSiswa'   => ModelSiswa::count(),
            'totalBuku'    => ModelBuku::count(),
            'totalPetugas' => ModelPetugas::count(),
        ]);
    }
}
