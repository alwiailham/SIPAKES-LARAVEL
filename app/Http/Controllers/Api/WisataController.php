<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wisata;
use App\Models\Activitylog;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{


    
    // ==========================
// ADMIN: LIHAT SEMUA wisata
// ==========================
public function adminIndex()
{
    return wisata::with(['user.rt.rw'])->latest()->get();
}

// ==========================
// ADMIN: DETAIL wisata
// ==========================
public function adminShow($id)
{
    return wisata::with(['user.rt.rw'])->findOrFail($id);
}

// ==========================
// ADMIN: HAPUS wisata
// ==========================
public function adminDestroy(Request $request, $id)
{
    $wisata = wisata::findOrFail($id);

    if ($wisata->foto) {
        Storage::disk('public')->delete($wisata->foto);
    }

    $wisata->delete();

    Activitylog::create([
        'user_id'    => $request->user()->id,
        'aktivitas'  => "Admin menghapus wisata ID {$id}: {$wisata->nama_usaha}",
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent()
    ]);

    return response()->json([
        'message' => 'wisata berhasil dihapus oleh admin'
    ]);
}




    public function index(Request $request)
    {
        return Wisata::where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required',
            'lokasi'      => 'nullable',
            'deskripsi'   => 'nullable',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('wisata', 'public');
        }

        $wisata = Wisata::create([
            'user_id'     => $request->user()->id,
            'nama_wisata' => $request->nama_wisata,
            'lokasi'      => $request->lokasi,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath
        ]);

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Menambahkan Wisata: {$wisata->nama_wisata}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json($wisata, 201);
    }

    public function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        $request->validate([
            'nama_wisata' => 'required',
            'lokasi'      => 'nullable',
            'deskripsi'   => 'nullable',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($wisata->foto) Storage::disk('public')->delete($wisata->foto);
            $wisata->foto = $request->file('foto')->store('wisata', 'public');
        }

        $wisata->update([
            'nama_wisata' => $request->nama_wisata,
            'lokasi'      => $request->lokasi,
            'deskripsi'   => $request->deskripsi,
        ]);


        

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Mengedit Wisata ID {$wisata->id}: {$wisata->nama_wisata}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json($wisata);
    }

        // ==========================
// DETAIL wisata (UNTUK EDIT)
// ==========================
public function show(Request $request, $id)
{
    $wisata = wisata::where('id', $id)
        ->where('user_id', $request->user()->id)
        ->firstOrFail();

    return response()->json($wisata);
}


    public function destroy(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        if ($wisata->foto) Storage::disk('public')->delete($wisata->foto);
        $wisata->delete();

        Activitylog::create([
            'user_id'   => $request->user()->id,
            'aktivitas' => "Menghapus Wisata ID {$id}: {$wisata->nama_wisata}",
            'ip_address'=> $request->ip(),
            'user_agent'=> $request->userAgent()
        ]);

        return response()->json(['message' => 'Wisata berhasil dihapus']);
    }

    public function publicIndex()
    {
        return Wisata::with('user.rt.rw')->get();
    }
}
