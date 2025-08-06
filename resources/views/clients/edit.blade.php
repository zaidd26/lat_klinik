@extends('be.master')
@section('Clients')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="page-title">Clients</h4>
            <a href="{{ route('clients.edit', $data->id) }}" class="btn btn-primary"> Edit Data Clients</a>
        </div>
    </div>
    <div class="ms-auto text-end">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Edit Data Clients
            </li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-fluid">
    <form action="{{ route('clients.update', $data->id) }}" method="POST" id="frmClients" enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h4 class="mb-4 text-center">Form Edit Data Clients</h4>

                        <div class="mb-4">
                            <label for="nama_lengkap" class="form-label fw-bold">Nama Clients</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan Nama Clients" value="{{ $data->nama_lengkap }}">
                        </div>

                        <div class="mb-4">
                            <label for="no_hp" class="form-label fw-bold">Nomer HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan Nomer HP" value="{{ $data->no_hp }}">
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" value="{{ $data->email }}">
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat">{{ $data->alamat }}</textarea>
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
                            <label for="tahun_lahir" class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" placeholder="Masukkan Tanggal Lahir" value="{{ $data->tanggal_lahir }}">
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="" disabled hidden>-- Status Akun --</option>
                                <option value="1" {{ $data->status == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ $data->status == '0' ? 'selected' : '' }}>Diblokir</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label fw-bold">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto">
                            @if($data->foto)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$data->foto) }}" alt="Foto Clients" class="img-thumbnail" style="max-width:120px;">
                                </div>
                            @endif
                        </div>

                        <div class="text-end">
                            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary me-3">
                                <i class="mdi mdi-arrow-left"></i> Batalkan
                            </a>
                            <button type="button" id="btnSimpan" class="btn btn-success">
                                <i class="mdi mdi-content-save"></i> Update Data Client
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
    const nama = document.getElementById('nama_lengkap');
    const no_hp = document.getElementById('no_hp');
    const email = document.getElementById('email');
    const alamat = document.getElementById('alamat');
    const jk = document.getElementById('jk');
    const tanggal_lahir = document.getElementById('tanggal_lahir');
    const status = document.getElementById('status');
    const foto = document.getElementById('foto');
    const form = document.getElementById('frmClients');
    const body = document.querySelector('body');

    function simpan() {
        if (nama.value == '') {
            nama.focus();
            swal("Invalid Data!", "Nama Clients must be filled in!", "error");
        } else if (no_hp.value == '') {
            no_hp.focus();
            swal("Invalid Data!", "No. HP must be filled in!", "error");
        } else if (email.value == '') {
            email.focus();
            swal("Invalid Data!", "Email must be filled in!", "error");
        } else if (alamat.value == '') {
            alamat.focus();
            swal("Invalid Data!", "Alamat must be filled in!", "error");
        } else if (jk.value == '') {
            jk.focus();
            swal("Invalid Data!", "Jenis Kelamin must be selected!", "error");
        } else if (tanggal_lahir.value == '') {
            tanggal_lahir.focus();
            swal("Invalid Data!", "Tanggal Lahir must be filled in!", "error");
        } else if (status.value == '') {
            status.focus();
            swal("Invalid Data!", "Status must be selected!", "error");
        } else {
            form.submit();
            swal("Good job!", "Data Clients Berhasil Diupdate!", "success");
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