<?php

namespace App\Http\Controllers;

use App\Models\ProfileModel;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ProfileModel::first();
        return view('profil.edit', [
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $request->validate([
            'nama_perusahaan' => 'required|min:5|max:255',
            'deskripsi' => 'required|min:5|max:255',
            'kontak_wa' => 'required|min:5|max:255',
            'instagram' => 'required|min:5|max:255',
            'about_us' => 'required|min:5|max:2000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = ProfileModel::where('uuid', $uuid)->first();
        $data->nama_perusahaan = $request->nama_perusahaan;
        $data->deskripsi = $request->deskripsi;
        $data->kontak_wa = $request->kontak_wa;
        $data->instagram = $request->instagram;
        $data->about_us = $request->about_us;

        if ($request->logo != null) {
            if ($data->logo != "") {
                if (file_exists(public_path('images/' . $data->logo))) {
                    unlink(public_path('images/' . $data->logo));
                }
            }

            $nama_gambar = 'img-' . time() . '-' . uniqid() . '.' . $request->logo->extension();
            $request->logo->move(public_path('images'), $nama_gambar);
            $data->logo  = $nama_gambar;
        }

        $data->save();
        return redirect(url(route('profil.index')))->with('success', 'Berhasil mengupdate data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
