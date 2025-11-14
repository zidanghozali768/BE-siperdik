<?php

namespace App\Http\Controllers\PPID;

use App\Http\Controllers\Controller;
use App\Models\PPID;
use Illuminate\Http\Request;

class PPIDController extends Controller
{
    // Get all PPID data
    public function index()
    {
        try {
            $ppidData = PPID::all();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $ppidData
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get single PPID data by ID
    public function show($id)
    {
        try {
            $ppidData = PPID::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $ppidData
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Create new PPID data
      public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                // HAPUS 'user_id' dari validasi karena akan diisi otomatis
                'nama' => 'required|string',
                'divisi' => 'required|in:HPPH,PPPS,SDMO-D',
                'kategori_informasi' => 'required|in:informasi_berkala,informasi_tersedia_setiap_saat,informasi_serta_merta',
                'jenis_informasi' => 'nullable|array',
                'file_pdf' => 'nullable|string',
                'file_word' => 'nullable|string',
                'thumnail' => 'nullable|string',
                'status' => 'nullable|in:menunggu,terkirim',
            ]);

            // Tambahkan user_id dari user yang sedang login
            $validated['user_id'] = $request->user()->id; // ← OTOMATIS DARI AUTH USER
            
            // Atau bisa juga menggunakan cara ini:
            // $validated['user_id'] = auth()->user()->id;

            $ppidData = PPID::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dibuat',
                'data' => $ppidData->load('user') // include user data dalam response
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update PPID data
    public function update(Request $request, $id)
    {
        try {
            $ppidData = PPID::findOrFail($id);

            $validated = $request->validate([
                // HAPUS 'user_id' dari validasi - user tidak boleh mengubah user_id
                'nama' => 'sometimes|required|string',
                'divisi' => 'sometimes|required|in:HPPH,PPPS,SDMO-D',
                'kategori_informasi' => 'sometimes|required|in:informasi_berkala,informasi_tersedia_setiap_saat,informasi_serta_merta',
                'jenis_informasi' => 'nullable|array',
                'file_pdf' => 'nullable|string',
                'file_word' => 'nullable|string',
                'thumnail' => 'nullable|string',
                'status' => 'nullable|in:menunggu,terkirim',
            ]);

            $ppidData->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $ppidData->fresh()->load('user')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete PPID data
    public function destroy($id)
    {
        try {
            $ppidData = PPID::findOrFail($id);
            $ppidData->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
