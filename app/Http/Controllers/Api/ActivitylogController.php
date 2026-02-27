<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activitylog;

class ActivitylogController extends Controller
{
    /**
     * ==========================
     * ADMIN: LIHAT SEMUA AKTIVITAS
     * ==========================
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Hanya admin yang boleh lihat semua log
        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak'
            ], 403);
        }

        return Activitylog::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * ==========================
     * RT: LIHAT AKTIVITAS SENDIRI
     * ==========================
     */
    public function myLogs(Request $request)
    {
        return Activitylog::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * ==========================
     * ADMIN: HAPUS LOG (OPSIONAL)
     * ==========================
     */
    public function destroy($id, Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak'
            ], 403);
        }

        Activitylog::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Log aktivitas berhasil dihapus'
        ]);
    }
}
