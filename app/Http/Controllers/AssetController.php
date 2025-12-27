<?php

namespace App\Http\Controllers;

use App\Models\Asset; // Penting: Hubungkan ke Model Asset
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = Asset::all(); // Mengambil semua data dari tabel assets
    return response()->json([
        'status' => 'success',
        'message' => 'Data Aset Berhasil Diambil',
        'data' => $assets
    ]);
    // 1. Inisialisasi query dari model Asset
    $query = Asset::query();

    // 2. Logika Pencarian: Sekarang variabel $request sudah dikenali
    if ($request->has('search')) {
        $keyword = $request->search;
        $query->where('nama_asset', 'like', "%" . $keyword . "%")
              ->orWhere('kategori', 'like', "%" . $keyword . "%");
    }

    // ... sisa kode lainnya
    }

    // TAMBAHKAN FUNGSI INI UNTUK MENYIMPAN DATA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_asset' => 'required',
            'kategori'   => 'required',
            'jumlah'     => 'required|integer',
            'status'     => 'required'
        ]);

        $asset = Asset::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Aset Berhasil Disimpan!',
            'data' => $asset
        ], 201);
    }
    public function destroy($id)
{
    $asset = Asset::find($id);

    if (!$asset) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    $asset->delete();

    return response()->json(['message' => 'Aset berhasil dihapus']);
}
public function update(Request $request, $id)
{
    // 1. Cari data aset berdasarkan ID
    $asset = Asset::find($id);

    // 2. Jika data tidak ditemukan, kirim pesan error
    if (!$asset) {
        return response()->json([
            'message' => 'Data aset tidak ditemukan untuk diupdate'
        ], 404);
    }

    // 3. Validasi data yang masuk (sama seperti saat store)
   // Validasi yang Lebih Kuat
    $validated = $request->validate([
        'nama_asset' => 'required|string|max:255|min:3', // Minimal 3 karakter
        'kategori'   => 'required|in:Elektronik,Furniture,Kendaraan', // Hanya boleh kategori ini
        'jumlah'     => 'required|integer|min:1', // Harus angka dan minimal 1
        'status'     => 'required|string'
    ]);

    $asset = Asset::create($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Aset Berhasil Disimpan!',
        'data' => $asset
    ], 201);
}

}

   