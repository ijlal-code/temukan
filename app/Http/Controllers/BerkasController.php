<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;

class BerkasController extends Controller
{
    // Halaman Utama: List Berkas & Generate QR
    public function index()
    {
        $data_berkas = Berkas::latest()->get();
        return view('berkas.index', compact('data_berkas'));
    }

    // Simpan Berkas Baru
   public function store(Request $request)
{
    // 1. Validasi input
    $validatedData = $request->validate([
        'nama_berkas' => 'required',
        'kode_unik'   => 'required|unique:berkas,kode_unik'
    ]);

    // 2. Simpan HANYA data yang sudah divalidasi (nama_berkas & kode_unik)
    // _token otomatis tidak ikut
    Berkas::create($validatedData);

    return back()->with('success', 'Berkas berhasil dibuat!');
}

    // Halaman Scanner
    public function scanPage()
    {
        return view('berkas.scan');
    }

    // API untuk Cek Validitas QR (Dipanggil via AJAX)
    public function checkQr(Request $request)
    {
        $kode = $request->kode;
        
        // Cek apakah kode ada di database
        $berkas = Berkas::where('kode_unik', $kode)->first();

        if ($berkas) {
            return response()->json([
                'status' => 'found',
                'message' => 'Berkas Valid!',
                'data' => $berkas
            ]);
        } else {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Berkas Tidak Dikenal'
            ]);
        }
    }
}