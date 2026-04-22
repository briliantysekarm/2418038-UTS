<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beranda;

class BerandaController extends Controller
{
    public function index(){
        // fungsi $beranda yaitu sebagai query/panggilan yang akan digunakan untuk mengambil data 
        // dari database yang sebelumnya sudah dipanggil oleh model Beranda
        $berita = Beranda::all();
        return view('user', compact('berita'));
    }
}
