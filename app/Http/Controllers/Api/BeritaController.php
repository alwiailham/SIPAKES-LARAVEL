<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Activitylog;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{


        // ==========================
// ADMIN: LIHAT SEMUA berita
// ==========================
public function adminIndex()
{
    return berita::with(['user.rt.rw'])->latest()->get();
}

// ==========================
// ADMIN: DETAIL berita
// ==========================
public function adminShow($id)
{
    return berita::with(['user.rt.rw'])->findOrFail($id);
}

// ==========================
// ADMIN: HAPUS berita
// ==========================
public function adminDestroy(Request $request, $id)
{
    $berita = berita::findOrFail($id);

    if ($berita->foto) {
        Storage::disk('public')->delete($berita->foto);
    }

    $berita->delete();

    Activitylog::create([
        'user_id'    => $request->user()->id,
        'aktivitas'  => "Admin menghapus berita ID {$id}: {$berita->nama_usaha}",
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent()
    ]);

    return response()->json([
        'message' => 'berita berhasil dihapus oleh admin'
    ]);
}




    public function index(Request $request)
    {
        return Berita::where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi'   => 'required',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('berita', 'public');
        }

        $berita = Berita::create([
            'user_id' => $request->user()->id,
            'judul'   => $request->judul,
            'isi'     => $request->isi,
            'tanggal' => now(),
            'foto'    => $fotoPath
        ]);

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Menambahkan Berita: {$berita->judul}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json($berita, 201);
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'isi'   => 'required',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($berita->foto) Storage::disk('public')->delete($berita->foto);
            $berita->foto = $request->file('foto')->store('berita', 'public');
        }

        $berita->update([
            'judul' => $request->judul,
            'isi'   => $request->isi,
        ]);

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Mengedit Berita ID {$berita->id}: {$berita->judul}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json($berita);
    }

        // ==========================
// DETAIL UMKM (UNTUK EDIT)
// ==========================
public function show(Request $request, $id)
{
    $berita = berita::where('id', $id)
        ->where('user_id', $request->user()->id)
        ->firstOrFail();

    return response()->json($berita);
}

    public function destroy(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->foto) Storage::disk('public')->delete($berita->foto);
        $berita->delete();

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Menghapus Berita ID {$id}: {$berita->judul}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json(['message' => 'Berita berhasil dihapus']);
    }

    public function publicIndex()
    {
        return Berita::with('user.rt.rw')->get();
    }



            public function detail($id)
            {
                $berita = Berita::with('user.rt.rw')->findOrFail($id);
                $beritaTerbaru = Berita::latest()->take(5)->get();

                return view('landing.berita.detail', compact('berita', 'beritaTerbaru'));
            }


            public function public(Request $request)
            {
                // Ambil data berita dengan relasi user, rt, dan rw
                $berita = Berita::with(['user.rt.rw'])
                    ->orderBy('tanggal', 'desc')
                    ->get();

                // Kirim data berita ke view
                return view('landing.berita', compact('berita'));
            }
            

        }


