@extends('layout')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Testimoni</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <div class="col-12 text-end">
                    <button class="btn bg-gradient-dark mb-0 mx-3 my-3" id="btnTambah"><i class="material-symbols-rounded text-sm">add</i>&nbsp;&nbsp;Tambah Testimoni</button>
                </div>
                <div id="alert-area"></div>
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0" id="tabelTestimoni">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nama Pemberi</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Isi Testimoni</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalTestimoni" tabindex="-1" aria-labelledby="modalTestimoniLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-dark">
                <h5 class="modal-title text-white" id="modalTestimoniLabel">Tambah Testimoni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTestimoni">
                    <input type="hidden" id="testimoni_id">
                    <div class="mb-3">
                        <label for="nama_pemberi_testimoni" class="form-label">Nama Pemberi</label>
                        <input type="text" class="form-control" id="nama_pemberi_testimoni" required>
                    </div>
                    <div class="mb-3">
                        <label for="isi_testimoni" class="form-label">Isi Testimoni</label>
                        <textarea class="form-control" id="isi_testimoni" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn bg-gradient-dark text-white" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    fetchTestimoni();

    function fetchTestimoni() {
        $.get('/testimoni-data', function(res) {
            let rows = '';
            res.data.forEach(function(item, i) {
                rows += `<tr>
                    <td>${i+1}</td>
                    <td>${item.nama_pemberi_testimoni}</td>
                    <td>${item.isi_testimoni}</td>
                    <td>
                        <button class="badge badge-sm bg-gradient-dark btnEdit" data-id="${item.id}"><i class="material-symbols-rounded text-sm">edit</i> Edit</button>
                        <button class="badge badge-sm bg-gradient-dark btnHapus" data-id="${item.id}"><i class="material-symbols-rounded text-sm">delete</i> Hapus</button>
                    </td>
                </tr>`;
            });
            $('#tabelTestimoni tbody').html(rows);
        });
    }

    $('#btnTambah').click(function() {
        $('#modalTestimoniLabel').text('Tambah Testimoni');
        $('#formTestimoni')[0].reset();
        $('#testimoni_id').val('');
        $('#modalTestimoni').modal('show');
    });

    $(document).on('click', '.btnEdit', function() {
        let id = $(this).data('id');
        $.get(`/testimoni/${id}`, function(res) {
            $('#modalTestimoniLabel').text('Edit Testimoni');
            $('#testimoni_id').val(res.id);
            $('#nama_pemberi_testimoni').val(res.nama_pemberi_testimoni);
            $('#isi_testimoni').val(res.isi_testimoni);
            $('#modalTestimoni').modal('show');
        });
    });

    $('#btnSimpan').click(function() {
        let id = $('#testimoni_id').val();
        let data = {
            nama_pemberi_testimoni: $('#nama_pemberi_testimoni').val(),
            isi_testimoni: $('#isi_testimoni').val(),
            _token: '{{ csrf_token() }}'
        };
        if(id) {
            $.ajax({
                url: `/testimoni/${id}`,
                type: 'PUT',
                data: data,
                success: function(res) {
                    $('#modalTestimoni').modal('hide');
                    fetchTestimoni();
                    showAlert(res.success, 'success');
                },
                error: function(xhr) {
                    showAlert(xhr.responseJSON.errors, 'danger');
                }
            });
        } else {
            $.post('/testimoni', data, function(res) {
                $('#modalTestimoni').modal('hide');
                fetchTestimoni();
                showAlert(res.success, 'success');
            }).fail(function(xhr) {
                showAlert(xhr.responseJSON.errors, 'danger');
            });
        }
    });

    $(document).on('click', '.btnHapus', function() {
        if(confirm('Yakin ingin menghapus testimoni ini?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/testimoni/${id}`,
                type: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function(res) {
                    fetchTestimoni();
                    showAlert(res.success, 'success');
                }
            });
        }
    });

    function showAlert(message, type) {
        let html = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${typeof message === 'string' ? message : Object.values(message).join('<br>')}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
        $('#alert-area').html(html);
        setTimeout(() => { $('#alert-area').html(''); }, 3000);
    }
});
</script>
@endpush
