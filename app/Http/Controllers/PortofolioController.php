<?php
namespace App\Http\Controllers;

use App\Models\DataPribadi;
use App\Models\Pendidikan;
use App\Models\Portofolio;
use App\Models\Kontak;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index()
    {
        $profil = DataPribadi::first();
        $pendidikan = Pendidikan::all();
        $portofolio = Portofolio::all();

        return view('portofolio.index', compact('profil', 'pendidikan', 'portofolio'));
    }
    public function kirimKontak(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'subjek' => 'required|string|max:200',
            'pesan' => 'required|string',
        ]);
        Kontak::create($validated);
        return back()->with('sukses', 'Pesan berhasil dikirim.');
    }
}