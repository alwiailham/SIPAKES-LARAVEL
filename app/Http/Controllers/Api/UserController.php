<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * ==========================
     * BUAT AKUN ADMIN
     * ==========================
     */
    public function createAdmin(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
            'rt_id'    => null,
            'rw_id'    => null,
        ]);

        return response()->json([
            'message' => 'Akun Admin berhasil dibuat',
            'user'    => $user
        ], 201);
    }

 /**
     * ==========================
     * LIST AKUN RT
     * ==========================
     */
    public function akunRt()
    {
        return response()->json(
            User::with('rt.rw')
                ->where('role', 'rt')
                ->get()
        );
    }

    /**
     * ==========================
     * BUAT AKUN RT
     * ==========================
     */
    public function createRtAccount(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string|max:255',
                'username' => 'required|string|unique:users,username',
                'password' => 'required|string|min:6',
                'rt_id'    => 'required|exists:rt,id',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        }

        $rt = Rt::findOrFail($request->rt_id);

        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'role'      => 'rt',
            'rt_id'     => $rt->id,
            'rw_id'     => $rt->rw_id,
        ]);

        return response()->json([
            'message' => 'Akun Ketua RT berhasil dibuat',
            'user'    => $user
        ], 201);
    }

    /**
     * ==========================
     * UPDATE AKUN RT
     * ==========================
     */
    public function updateRt(Request $request, $id)
    {
        $user = User::where('role', 'rt')->findOrFail($id);

        $request->validate([
            'name'     => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $user->update([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => $request->password
                ? Hash::make($request->password)
                : $user->password,
        ]);

        return response()->json(['message' => 'Akun RT berhasil diperbarui']);
    }

        public function destroy($id)
    {
        user::findOrFail($id)->delete();
        return response()->json(['message' => 'Akun Rt Berhasil dihapus']);
    }

}