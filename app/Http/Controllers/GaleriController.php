<?php

namespace App\Http\Controllers;

use App\Models\GaleriModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = GaleriModel::get(); 
        return view('galeri.index',[
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('galeri.create',[]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|min:5|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = new galeriModel();
        $data->uuid = Str::uuid();
        $data->judul = $request->judul;

        # Proses uploading gambar
        $nama_gambar = 'img-' . time() . '-' . uniqid() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images'), $nama_gambar);
        $data->gambar = $nama_gambar;
        $data->save();


        return redirect(url(route('galeri.index')))->with('success', 'Berhasil menambahkan data');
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
        $data = galeriModel::where('uuid',$uuid)->first(); 
        return view('galeri.edit',[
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
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = galeriModel::where('uuid',$uuid)->first(); 
        $data->judul = $request->judul;

        if ($request->gambar != null) {
            if (file_exists(public_path('images/' . $data->gambar))) {
                unlink(public_path('images/' . $data->gambar));
            }

            $nama_gambar = 'img-' . time() . '-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $nama_gambar);
            $data->gambar  = $nama_gambar;
        }

        $data->save();
        return redirect(url(route('galeri.index')))->with('success', 'Berhasil mengupdate data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $data = galeriModel::where('uuid',$uuid)->first(); 
        if ($data->gambar != "") {
            if (file_exists(public_path('images/' . $data->gambar))) {
                unlink(public_path('images/' . $data->gambar));
            }
        }
        $data->delete();
        return redirect(url(route('galeri.index')))->with('success', 'Berhasil menghapus data');
    }
}
