@extends('layout')

@section('content')


<div class="container-fluid py-2">
  <div class="row">
    <div class="col-7">
      <div class="card my-4">
        <h6 class="text-white text-capitalize ps-3">Edit Company Data</h6>
        <div class="card-body pb-2">
          <form role="form" class="text-start" method="POST" action="{{ url(route('profil.update', $data->uuid)) }}" enctype="multipart/form-data">
          @method('PUT')  
          @csrf
            <div class="input-group input-group-outline my-3">
              <label class="form-label">Nama Perusahaan</label>
              <input name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan', $data->nama_perusahaan) }}"  class="form-control">
            </div>
            @error('nama_perusahaan')
            <div class="small text-danger">{{ $message }}</div>
            @enderror


            <div class="input-group input-group-outline my-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" required class="form-control" >{{ old('deskripsi', $data->deskripsi) }}</textarea>
            </div>
            @error('deskripsi')
            <div class="small text-danger">{{ $message }}</div>
            @enderror

            <div class="input-group input-group-outline my-3">
              <label class="form-label">About Us</label>
              <textarea name="about_us" required class="form-control" id="ckeditor">{{ old('about_us', $data->about_us) }}</textarea>
            </div>
            @error('about_us')
            <div class="small text-danger">{{ $message }}</div>
            @enderror

            <div class="input-group input-group-outline my-3">
              <label class="form-label">Kontak WA</label>
              <input name="kontak_wa" type="text" value="{{ old('kontak_wa', $data->kontak_wa) }}"  class="form-control">
            </div>
            @error('kontak_wa')
            <div class="small text-danger">{{ $message }}</div>
            @enderror

            <div class="input-group input-group-outline my-3">
              <label class="form-label">Instagram</label>
              <input name="instagram" type="text" value="{{ old('instagram', $data->instagram) }}"  class="form-control">
            </div>
            @error('instagram')
            <div class="small text-danger">{{ $message }}</div>
            @enderror

            <div class="input-group input-group-outline my-3">
              <label class="form-label"></label>
              <input type="file" name="logo" class="form-control" />

              @if($data->logo)
              <div class="mt-2">
                <img width="50%" src="/images/{{$data->logo}}" alt="Gambar">
              </div>
              @endif
            </div>
            @error('logo')
            <div class="small text-danger">{{ $message }}</div>
            @enderror


            <div class="text-center">
              <button type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>


@endsection

@include('partial.ck-editor')