<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use Illuminate\Http\Request;

class RwController extends Controller
{
    public function index()
    {
        return Rw::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_rw' => 'required'
        ]);

        return Rw::create($request->all());
    }

    public function update(Request $request, $id)
    {
        $rw = Rw::findOrFail($id);
        $rw->update($request->all());

        return $rw;
    }

    public function destroy($id)
    {
        Rw::findOrFail($id)->delete();
        return response()->json(['message' => 'RW dihapus']);
    }
}
