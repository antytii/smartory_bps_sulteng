{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if (Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{-- (Icon Alert Sama) --}}
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
                        <strong>Berhasil!</strong> {{ Session::get('success') }}
                    </div>
                @elseif (Session::get('fail'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{-- (Icon Alert Sama) --}}
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
                        <strong>Gagal!</strong> {{ Session::get('fail') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Management Admin</h4>
                        <a href="{!! url('/management-admin/create') !!}" class="btn btn-primary">Tambah Admin</a>
                    </div>
                    <div class="card-body">
                        
                        <form class="mb-4">
                            <div class="form-group row d-flex justify-content-center">
                                <div class="col-lg-6 col-md-8 col-12">
                                    <div class="row">
                                        <label class="align-self-center mr-3" for="filterFungsi">Fungsi:</label>
                                        <select id="filterFungsi" class="form-control col" name="fungsi" onchange="filterAdmin()">
                                            <option value="0">Semua Fungsi</option>
                                            @foreach ($fungsi as $fung)
                                                <option value="{{ $fung->KodeFungsi }}">{{ $fung->Fungsi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table id="tableAdmin" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Fungsi</th>
                                        <th>Jabatan</th>
                                        <th>Role</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $emp)
                                        <tr>
                                            <td>{{ $emp->NIP }}</td>
                                            <td>{{ $emp->Nama }}</td>
                                            <td>{{ $emp->KodeFungsi ? $emp->function_->Fungsi : '-' }}</td>
                                            <td>{{ $emp->KodeJabatan ? $emp->position->NamaJabatan : '-' }}</td>
                                            <td><span class="badge light badge-info">Admin</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-success light sharp" data-toggle="dropdown">
                                                        <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24" />
                                                                <circle fill="#000000" cx="5" cy="12" r="2" />
                                                                <circle fill="#000000" cx="12" cy="12" r="2" />
                                                                <circle fill="#000000" cx="19" cy="12" r="2" />
                                                            </g>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <form action="/management-admin/{{ $emp->NIP }}/revoke" method="post" id="form-revoke-{{ $emp->NIP }}">
                                                            @method('put')
                                                            @csrf
                                                            <button type="button" class="dropdown-item" onclick="confirmRevoke('{{ $emp->NIP }}')">
                                                                <i class="fa fa-user-times text-danger mr-2"></i>Cabut Akses
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmRevoke(nip) {
            Swal.fire({
                title: 'Cabut Akses Admin?',
                text: "Pegawai ini akan dikembalikan menjadi user biasa.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Cabut!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-revoke-' + nip).submit();
                }
            });
        }
    </script>

    {{-- SCRIPT AJAX UNTUK FILTER FUNGSI --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function filterAdmin() {
            var fungsi = $('#filterFungsi').val();
            var table = $('#tableAdmin').DataTable();

            $.ajax({
                url: '/management-admin/list/' + fungsi,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    table.clear(); // Bersihkan isi tabel lama

                    if(data.length > 0) {
                        $.each(data, function(index, item) {
                            table.row.add([
                                item.NIP,
                                item.Nama,
                                item.Fungsi,
                                item.Jabatan,
                                item.Role,
                                item.act
                            ]);
                        });
                    }
                    table.draw(); // Gambar ulang tabel
                },
                error: function(xhr, status, error) {
                    console.error("Gagal mengambil data filter: ", error);
                }
            });
        }

        // Jalankan DataTables saat pertama kali halaman dimuat
        $(document).ready(function() {
            setTimeout(function() {
                $('#tableAdmin').DataTable({
                    language: {
                        emptyTable: "Tidak ada admin pada fungsi ini."
                    }
                });
            }, 500); 
        });
    </script>
@endsection