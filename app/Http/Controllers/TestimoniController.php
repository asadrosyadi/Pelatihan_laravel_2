<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Testimoni;

class TestimoniController extends Controller
{
    // Endpoint khusus untuk AJAX agar return JSON
    public function getData()
    {
        $data = Testimoni::latest()->get();
        return response()->json(['data' => $data]);
    }
    public function index()
    {
        $data = Testimoni::latest()->get();
        return view('testimoni.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemberi_testimoni' => 'required|string|max:255',
            'isi_testimoni' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $testimoni = Testimoni::create($request->only('nama_pemberi_testimoni', 'isi_testimoni'));
        return response()->json(['success' => 'Testimoni berhasil ditambahkan', 'data' => $testimoni]);
    }

    public function show($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        return response()->json($testimoni);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemberi_testimoni' => 'required|string|max:255',
            'isi_testimoni' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->update($request->only('nama_pemberi_testimoni', 'isi_testimoni'));
        return response()->json(['success' => 'Testimoni berhasil diupdate', 'data' => $testimoni]);
    }

    public function destroy($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->delete();
        return response()->json(['success' => 'Testimoni berhasil dihapus']);
    }
}
