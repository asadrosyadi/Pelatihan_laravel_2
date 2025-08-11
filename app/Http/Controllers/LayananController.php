<?php

namespace App\Http\Controllers;

use App\Models\LayananModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = LayananModel::get(); 
        return view('layanan.index',[
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layanan.create',[]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|min:5|max:255',
            'deskripsi' => 'required|min:5|max:2000',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = new LayananModel();
        $data->uuid = Str::uuid();
        $data->judul = $request->judul;
        $data->deskripsi = $request->deskripsi;

        # Proses uploading gambar
        $nama_gambar = 'img-' . time() . '-' . uniqid() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images'), $nama_gambar);
        $data->gambar = $nama_gambar;
        $data->save();


        return redirect(url(route('layanan.index')))->with('success', 'Berhasil menambahkan data');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        $data = LayananModel::where('uuid',$uuid)->first(); 
        return view('layanan.edit',[
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $request->validate([
            'judul' => 'required|min:5|max:255',
            'deskripsi' => 'required|min:5|max:2000',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = LayananModel::where('uuid',$uuid)->first(); 
        $data->judul = $request->judul;
        $data->deskripsi = $request->deskripsi;

        if ($request->gambar != null) {
            if (file_exists(public_path('images/' . $data->gambar))) {
                unlink(public_path('images/' . $data->gambar));
            }

            $nama_gambar = 'img-' . time() . '-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $nama_gambar);
            $data->gambar  = $nama_gambar;
        }

        $data->save();
        return redirect(url(route('layanan.index')))->with('success', 'Berhasil mengupdate data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $data = LayananModel::where('uuid',$uuid)->first(); 
        if ($data->gambar != "") {
            if (file_exists(public_path('images/' . $data->gambar))) {
                unlink(public_path('images/' . $data->gambar));
            }
        }
        $data->delete();
        return redirect(url(route('layanan.index')))->with('success', 'Berhasil menghapus data');
    }
}
