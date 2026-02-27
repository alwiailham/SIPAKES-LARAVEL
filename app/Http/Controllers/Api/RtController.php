<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use Illuminate\Http\Request;

class RtController extends Controller
{
    public function index()
    {
        return Rt::with('rw')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'rw_id' => 'required',
            'nomor_rt' => 'required'
        ]);

        return Rt::create($request->all());
    }

        public function update(Request $request, $id)
    {
        $rt = Rt::findOrFail($id);
        $rt->update($request->all());

        return $rt;
    }

    public function destroy($id)
    {
        Rt::findOrFail($id)->delete();
        return response()->json(['message' => 'RT dihapus']);
    }
}
