@extends('be.master')
@section('Hero')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="page-title">
                Hero
            </h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('hero.index') }}">Hero</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Edit Data Hero
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <form action="{{ route('hero.update', $data) }}" method="POST" id="frmHero" enctype="multipart/form-data">
    @method('PUT')    
    @csrf
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h4 class="mb-4 text-center">Form Edit Data Hero</h4>
                        <div class="mb-4">
                            <label for="judul1" class="form-label fw-bold">Judul 1</label>
                            <input type="text" class="form-control" id="judul1" name="judul1" 
                            placeholder="Masukkan Judul ke-1" value="{{ $data->judul1 }}">
                        </div>

                        <div class="mb-4">
                            <label for="judul2" class="form-label fw-bold">Judul 2</label>
                            <input type="text" class="form-control" id="judul2" name="judul2" 
                            placeholder="Masukkan Judul ke-2" value="{{ $data->judul2 }}">
                        </div>

                        <div class="mb-4">
                            <label for="judul3" class="form-label fw-bold">Judul 3</label>
                            <input type="text" class="form-control" id="judul3" name="judul3" 
                            placeholder="Masukkan Judul ke-3" value="{{ $data->judul3 }}">
                        </div>

                        <div class="mb-4">
                            <label for="url_img" class="form-label fw-bold">Background Gambar</label>
                            <input type="file" class="form-control" id="url_img" name="url_img">
                        </div>

                        <div class="mb-4 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="aktif" name="aktif" 
                            @if ($data ->aktif == 1) checked @endif>
                            <label class="form-check-label fw-bold" for="aktif" id="lblAktif">Aktif</label>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('hero.index') }}" class="btn btn-outline-secondary me-3">
                                <i class="mdi mdi-arrow-left"></i> Batalkan
                            </a>
                            <button type="button" id="btnSimpan" class="btn btn-success">
                                <i class="mdi mdi-content-save"></i> Edit Hero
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
        const judul1 = document.getElementById('judul1');
        const judul2 = document.getElementById('judul2');
        const judul3 = document.getElementById('judul3');
        const url_img = document.getElementById('url_img');
        const form = document.getElementById('frmHero');
        const pesan = document.getElementById('pesan');
        const body = document.querySelector('body');
        const aktif = document.getElementById('aktif');
        const lblAktif = document.getElementById('lblAktif');

        function checkbox() {
            if (aktif.checked == true) {
                //aktif.value = on;
                lblAktif.innerHTML = 'Aktif';
            } else {
                lblAktif.innerHTML = 'Non Aktif';
            }
        }

        aktif.onclick = function() {
            checkbox();
        }

        function simpan() {
        if (judul1.value == '') {
            judul1.focus()
            swal("Invalid Data!", "Judul 1 must be filled in!", "error")
        }else if (judul2.value == '') {
            judul2.focus()
            swal("Invalid Data!", "Judul 2 must be filled in!", "error")
        } else if (judul3.value == '') {
            judul3.focus()
            swal("Invalid Data!", "Judul 3 must be filled in!", "error")
        } else if (url_img.value == '') {
            url_img.focus()
            swal("Invalid Data!", "Background must be filled in!", "error")
        } else {
           form.submit()
            swal("Good job!", "Data Hero Berhasil di Update!", "success")
            }
        }

        btnSave.onclick = function(){
            simpan()
        }

        body.onload = function(){
            checkbox()
        }
    </script>
           
@endsection