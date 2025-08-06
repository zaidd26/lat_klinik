@extends('be.master')
@section('Doctor')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="page-title">Doctor</h4>
            <a href="{{ route('doctor.edit', $data->id) }}" class="btn btn-primary"> Edit Data Dokter</a>
        </div>
    </div>
    <div class="ms-auto text-end">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Doctor</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Edit Data Dokter
            </li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-fluid">
    <form action="{{ route('doctor.update', $data->id) }}" method="POST" id="frmDokter" enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h4 class="mb-4 text-center">Form Edit Data Dokter</h4>

                        <div class="mb-4">
                            <label for="nama_dokter" class="form-label fw-bold">Nama Dokter</label>
                            <input type="text" class="form-control" id="nama_dokter" name="nama_dokter" placeholder="Masukkan Nama Dokter" value="{{ $data->nama_dokter }}">
                        </div>

                        <div class="mb-4">
                            <label for="gelar_depan" class="form-label fw-bold">Gelar Depan</label>
                            <input type="text" class="form-control" id="gelar_depan" name="gelar_depan" placeholder="Masukkan Gelar Depan" value="{{ $data->gelar_depan }}">
                        </div>

                        <div class="mb-4">
                            <label for="gelar_belakang" class="form-label fw-bold">Gelar Belakang</label>
                            <input type="text" class="form-control" id="gelar_belakang" name="gelar_belakang" placeholder="Masukkan Gelar Belakang" value="{{ $data->gelar_belakang }}">
                        </div>

                        <div class="mb-4">
                            <label for="spesialis" class="form-label fw-bold">Spesialis</label>
                            <input type="text" class="form-control" id="spesialis" name="spesialis" placeholder="Masukkan Spesialis" value="{{ $data->spesialis }}">
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat">{{ $data->alamat }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="telepon" class="form-label fw-bold">No. Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Masukkan No. Telepon" value="{{ $data->telepon }}">
                        </div>

                        <div class="mb-4">
                            <label for="jk" class="form-label fw-bold">Jenis Kelamin</label>
                            <select class="form-control" id="jk" name="jk" required>
                                <option value="" disabled hidden>-- Jenis Kelamin --</option>
                                <option value="L" {{ $data->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $data->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="agama" class="form-label fw-bold">Agama</label>
                            <select class="form-control" id="agama" name="agama" required>
                                <option value="" disabled hidden>-- Agama --</option>
                                <option value="I" {{ $data->agama == 'I' ? 'selected' : '' }}>Islam</option>
                                <option value="K" {{ $data->agama == 'K' ? 'selected' : '' }}>Kristen</option>
                                <option value="P" {{ $data->agama == 'P' ? 'selected' : '' }}>Protestan</option>
                                <option value="B" {{ $data->agama == 'B' ? 'selected' : '' }}>Budha</option>
                                <option value="H" {{ $data->agama == 'H' ? 'selected' : '' }}>Hindu</option>
                                <option value="A" {{ $data->agama == 'A' ? 'selected' : '' }}>Atheis</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label fw-bold">Foto Dokter</label>
                            <input type="file" class="form-control" id="foto" name="foto">
                            @if($data->foto)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$data->foto) }}" alt="Foto Dokter" class="img-thumbnail" style="max-width:120px;">
                                </div>
                            @endif
                        </div>

                        {{-- 
                        <div class="mb-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status_aktif" name="status_aktif" {{ $data->status_aktif == 1 ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="status_aktif" id="lblAktif">Aktif</label>
                        </div>
                        --}}
                        <input type="hidden" name="status_aktif" value="1">

                        <div class="text-end">
                            <a href="{{ route('doctor.index') }}" class="btn btn-outline-secondary me-3">
                                <i class="mdi mdi-arrow-left"></i> Batalkan
                            </a>
                            <button type="button" id="btnSimpan" class="btn btn-success">
                                <i class="mdi mdi-content-save"></i> Update Dokter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const btnSave = document.getElementById('btnSimpan');
    const nama = document.getElementById('nama_dokter');
    const gelar_depan = document.getElementById('gelar_depan');
    const gelar_belakang = document.getElementById('gelar_belakang');
    const spesialis = document.getElementById('spesialis');
    const alamat = document.getElementById('alamat');
    const telepon = document.getElementById('telepon');
    const jk = document.getElementById('jk');
    const agama = document.getElementById('agama');
    const foto = document.getElementById('foto');
    const form = document.getElementById('frmDokter');
    const body = document.querySelector('body');

    function simpan() {
        if (nama.value == '') {
            nama.focus();
            swal("Invalid Data!", "Nama Dokter must be filled in!", "error");
        } else if (gelar_depan.value == '') {
            gelar_depan.focus();
            swal("Invalid Data!", "Gelar Depan must be filled in!", "error");
        } else if (gelar_belakang.value == '') {
            gelar_belakang.focus();
            swal("Invalid Data!", "Gelar Belakang must be filled in!", "error");
        } else if (spesialis.value == '') {
            spesialis.focus();
            swal("Invalid Data!", "Spesialis must be filled in!", "error");
        } else if (alamat.value == '') {
            alamat.focus();
            swal("Invalid Data!", "Alamat must be filled in!", "error");
        } else if (telepon.value == '') {
            telepon.focus();
            swal("Invalid Data!", "No. Telepon must be filled in!", "error");
        } else if (jk.value == '') {
            jk.focus();
            swal("Invalid Data!", "Jenis Kelamin must be selected!", "error");
        } else if (agama.value == '') {
            agama.focus();
            swal("Invalid Data!", "Agama must be selected!", "error");
        } else {
            form.submit();
            swal("Good job!", "Data Dokter Berhasil Diupdate!", "success");
        }
    }

    btnSave.onclick = function() {
        simpan();
    }

    body.onload = function() {
        // checkbox();
    }
</script>
           
@endsection