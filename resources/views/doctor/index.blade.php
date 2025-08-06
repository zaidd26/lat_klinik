@extends('be.master')
@section('Doctor')
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-12 d-flex no-block align-items-center">
        <h4 class="page-title">Doctor
          <div class="d-inline ms-5">
            <a href="{{ route('doctor.create') }}" class="btn btn-primary">Create</a>
          </div>
        </h4>
        <div class="ms-auto text-end">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Doctor</a></li>
              <li class="breadcrumb-item active" aria-current="page">
                Data Dokter
              </li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Data Dokter Di Database</h5>
            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th style="width: 200px; white-space: nowrap;">Nama Dokter</th>
                    <th>Spesialis</th>
                    <th>Status</th>
                    <th style="width: 120px; white-space: nowrap;">Jenis Kelamin</th>
                    <th style="width: 120px; white-space: nowrap;">Alamat</th>
                    <th>Telepon</th>
                    <th>Agama</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @if(count($datas) > 0)
                    @foreach ($datas as $nmr => $data)
                    <tr>
                      <td>{{ $nmr + 1 }}</td>
                      <td style="width: 200px; white-space: nowrap;">
                        {{ $data->gelar_depan ? $data->gelar_depan . ' ' : '' }}{{ $data->nama_dokter }}{{ $data->gelar_belakang ? ', ' . $data->gelar_belakang : '' }}
                      </td>
                      <td>{{ $data->spesialis }}</td>
                      <td>
                        @if ( $data->status == 1)
                            Aktif
                        @else
                            Tidak Aktif
                        @endif  
                      </td>
                      <td style="width: 120px; white-space: nowrap;">
                        @if($data->jk == 'L')
                          Laki-laki
                        @elseif($data->jk == 'P')
                          Perempuan
                        @else
                          -
                        @endif
                      </td>
                      <td style="width: 120px; white-space: nowrap;">
                        {{ $data->alamat }}</td>
                      <td>{{ $data->telepon }}</td>
                      <td>
                        @php
                          $agamaList = [
                            'I' => 'Islam',
                            'K' => 'Kristen',
                            'P' => 'Protestan',
                            'B' => 'Budha',
                            'H' => 'Hindu',
                            'A' => 'Atheis'
                          ];
                        @endphp
                        {{ $agamaList[$data->agama] ?? '-' }}
                      </td>
                      <td>
                        @if($data->foto)
                          <img class="img-thumbnail w-50" src="{{ asset('storage/'.$data->foto) }}" alt="Foto Dokter">
                        @else
                          -
                        @endif
                      </td>
                      <td class="text-center align-middle">
                        <a href="{{route('doctor.edit', $data)}}" title="Ubah Data Ini"><i class="me-2 mdi mdi-autorenew fs-2 text-warning"></i></a>        
                      </td>
                    </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="11" class="text-center">Tidak ada data dokter.</td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const body = document.querySelector('body');

    function tampil_pesan() {
      const simpan = "{{session('simpan')}}";
      const ubah = "{{session('ubah')}}";
      const hapus = "{{session('delete')}}";

      if (simpan.trim() !== '') {
        swal('Good Job!', 'Data Berhasil Disimpan', 'success');
      }
      if (hapus.trim() !== '') {
        swal('Deleted!', 'Data Berhasil Dihapus', 'success');
      }
    }

    document.querySelectorAll('.btn-hapus').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.getAttribute('data-id');
        const form = document.getElementById('form-delete-' + id);
        if (form) form.submit();
      });
    });

    tampil_pesan();
  </script>
@endsection