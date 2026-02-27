<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Activitylog;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    /* ==========================
       ADMIN: LIHAT SEMUA UMKM
    ========================== */
    public function adminIndex()
    {
        return Umkm::with(['user.rt.rw'])->latest()->get();
    }

    /* ==========================
       ADMIN: DETAIL UMKM
    ========================== */
    public function adminShow($id)
    {
        return Umkm::with(['user.rt.rw'])->findOrFail($id);
    }

    /* ==========================
       ADMIN: HAPUS UMKM
    ========================== */
    public function adminDestroy(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        if ($umkm->foto) {
            Storage::disk('public')->delete($umkm->foto);
        }

        $umkm->delete();

        Activitylog::create([
            'user_id'    => $request->user()->id,
            'aktivitas'  => 'Hapus UMKM',
            'keterangan' => 'UMKM: ' . $umkm->nama_usaha,
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'UMKM berhasil dihapus oleh admin'
        ]);
    }

    /* ==========================
       RT: LIHAT DATA SENDIRI
    ========================== */
    public function index(Request $request)
    {
        return Umkm::where('user_id', $request->user()->id)->get();
    }

    /* ==========================
       TAMBAH UMKM
    ========================== */
    public function store(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required',
            'pemilik'    => 'required',
            'deskripsi'  => 'nullable',
            'harga'      => 'nullable',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('umkm', 'public');
        }

        $umkm = Umkm::create([
            'user_id'    => $request->user()->id,
            'nama_usaha' => $request->nama_usaha,
            'pemilik'    => $request->pemilik,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
            'foto'       => $fotoPath
        ]);

        Activitylog::create([
            'user_id'    => $request->user()->id,
            'aktivitas'  => 'Tambah UMKM',
            'keterangan' => 'UMKM: ' . $umkm->nama_usaha,
            'ip_address' => $request->ip(),
        ]);

        return response()->json($umkm, 201);
    }

    /* ==========================
       UPDATE UMKM
    ========================== */
    public function update(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        $request->validate([
            'nama_usaha' => 'required',
            'pemilik'    => 'required',
            'deskripsi'  => 'nullable',
            'harga'      => 'nullable',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($umkm->foto) {
                Storage::disk('public')->delete($umkm->foto);
            }
            $umkm->foto = $request->file('foto')->store('umkm', 'public');
        }

        $umkm->update([
            'nama_usaha' => $request->nama_usaha,
            'pemilik'    => $request->pemilik,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
        ]);

        Activitylog::create([
            'user_id'    => $request->user()->id,
            'aktivitas'  => 'Edit UMKM',
            'keterangan' => 'UMKM: ' . $umkm->nama_usaha,
            'ip_address' => $request->ip(),
        ]);

        return response()->json($umkm);
    }

    /* ==========================
       DETAIL UMKM (EDIT)
    ========================== */
    public function show(Request $request, $id)
    {
        return Umkm::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
    }

    /* ==========================
       HAPUS UMKM (RT)
    ========================== */
    public function destroy(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        if ($umkm->foto) {
            Storage::disk('public')->delete($umkm->foto);
        }

        $umkm->delete();

        Activitylog::create([
            'user_id'    => $request->user()->id,
            'aktivitas'  => 'Hapus UMKM',
            'keterangan' => 'UMKM: ' . $umkm->nama_usaha,
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['message' => 'UMKM berhasil dihapus']);
    }

    /* ==========================
       PUBLIC: LIHAT SEMUA UMKM
    ========================== */
    public function publicIndex()
    {
        return Umkm::with('user.rt.rw')->get();
    }
}
