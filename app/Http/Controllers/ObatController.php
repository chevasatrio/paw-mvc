<?php

namespace App\Http\Controllers;

use App\Models\Obat; // Import Model Obat
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        // MENGAMBIL DATA DARI DATABASE (Langkah Utama Praktikum 7)
        $data_obat = Obat::all(); 

        return view('obat.index', compact('data_obat'));
    }
}