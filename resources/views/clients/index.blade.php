@extends('be.master')
@section('Clients')
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-12 d-flex no-block align-items-center">
        <h4 class="page-title">Clients
        </h4>
        <div class="ms-auto text-end">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Client</a></li>
              <li class="breadcrumb-item active" aria-current="page">
                Data Clients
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
            <h5 class="card-title">Data Clients Di Database</h5>
            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th >No.</th>
                    <th >Nama Clients</th>
                    <th style="width: 120px; white-space: nowrap;">Nomer HP</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th style="width: 120px; white-space: nowrap;">Jenis Kelamin</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @if(count($datas) > 0)
                    @foreach ($datas as $nmr => $data)
                    <tr>
                      <td>{{ $nmr + 1 }}</td>
                      <td>{{ $data->nama_lengkap }}</td>
                      <td>{{ $data->no_hp }}</td>
                      <td>{{ $data->email }}</td>
                      <td>{{ $data->alamat }}</td>
                      <td style="width: 120px; white-space: nowrap;">
                        @if($data->jk == 'L')
                          Laki-laki
                        @elseif($data->jk == 'P')
                          Perempuan
                        @else
                          -
                        @endif
                      </td>
                      <td>
                        @if ( $data->status == 1)
                            Aktif
                        @else
                            Tidak Aktif
                        @endif  
                      </td>
                      <td>
                        @if($data->foto)
                          <img class="img-thumbnail w-50" src="{{ asset('storage/'.$data->foto) }}" alt="Foto Dokter">
                        @else
                          -
                        @endif
                      </td>
                      <td class="text-center align-middle">
                        <a href="{{route('clients.edit', $data)}}" title="Ubah Data Ini"><i class="me-2 mdi mdi-autorenew fs-2 text-warning"></i></a>        
                      </td>
                    </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="11" class="text-center">Tidak ada data clients.</td>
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

      if (simpan.trim() !== '') {
        swal('Good Job!', 'Data Berhasil Disimpan', 'success');
      }
    }

    tampil_pesan();
  </script>
@endsection