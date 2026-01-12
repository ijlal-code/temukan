<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;

class BerkasController extends Controller
{
    public function index() {
        $data_berkas = Berkas::latest()->get();
        return view('berkas.index', compact('data_berkas'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_berkas' => 'required',
            'kode_unik' => 'required|unique:berkas,kode_unik'
        ]);
        Berkas::create($request->all());
        return redirect()->back();
    }

    // Fungsi Update Nama
    public function update(Request $request, $id) {
        $berkas = Berkas::findOrFail($id);
        $berkas->update(['nama_berkas' => $request->nama_berkas]);
        return redirect()->back()->with('success', 'Nama berkas diperbarui');
    }

    // Fungsi Hapus Berkas
    public function destroy($id) {
        Berkas::destroy($id);
        return redirect()->back()->with('success', 'Berkas dihapus');
    }

    public function scan() {
        return view('berkas.scan');
    }

    public function checkQR(Request $request) {
        $berkas = Berkas::where('kode_unik', $request->kode)->first();
        if ($berkas) {
            return response()->json(['status' => 'found', 'data' => $berkas]);
        }
        return response()->json(['status' => 'not_found']);
    }
}