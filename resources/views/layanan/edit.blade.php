@extends('layout')

@section('content')


<div class="container-fluid py-2">
  <div class="row">
    <div class="col-7">
      <div class="card my-4">
        <h6 class="text-white text-capitalize ps-3">Update <Datal></Datal></h6>
        <div class="card-body pb-2">
          <form role="form" class="text-start" method="POST" action="{{ url(route('layanan.update', $data->uuid)) }}" enctype="multipart/form-data">
          @method('PUT')  
          @csrf
            <div class="input-group input-group-outline my-3">
              <label class="form-label">Judul</label>
              <input name="judul" type="text" value="{{ old('judul', $data->judul) }}"  class="form-control">
            </div>
            @error('judul')
            <div class="small text-danger">{{ $message }}</div>
            @enderror


            <div class="input-group input-group-outline my-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" required class="form-control" id="ckeditor">{{ old('deskripsi', $data->deskripsi) }}</textarea>
            </div>
            @error('deskripsi')
            <div class="small text-danger">{{ $message }}</div>
            @enderror

            <div class="input-group input-group-outline my-3">
              <label class="form-label"></label>
              <input type="file" name="gambar" class="form-control" />

              @if($data->gambar)
              <div class="mt-2">
                <img width="50%" src="/images/{{$data->gambar}}" alt="Gambar">
              </div>
              @endif
            </div>
            @error('gambar')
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