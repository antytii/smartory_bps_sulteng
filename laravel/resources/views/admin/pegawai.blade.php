{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if (Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i
                                    class="mdi mdi-close"></i></span>
                        </button>
                        <strong>Berhasil!</strong> {{ Session::get('success') }}
                    </div>
                @elseif (Session::get('fail'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                            <polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2">
                            </polygon>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <span><i class="mdi mdi-check"></i></span>
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i
                                    class="mdi mdi-close"></i></span>
                        </button>
                        <strong>Gagal!</strong> {{ Session::get('fail') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Pegawai</h4>
                        <a href="{!! url('/pegawai/create') !!}" class="btn btn-primary">Tambah Pegawai</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Fungsi</th>
                                        <th>Jabatan</th>
                                        <th>Aktif</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($employee as $emp)
                                        <tr>
                                            <td><a href="{!! url('/pegawai') !!}/{{ $emp->NIP }}">{{ $emp->NIP }}</a></td>
                                            <td><a href="{!! url('/pegawai') !!}/{{ $emp->NIP }}">{{ $emp->Nama }}</a></td>
                                            <td>
                                                @if ($emp->KodeFungsi)
                                                    {{ $emp->function_->Fungsi }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($emp->KodeJabatan)
                                                    {{ $emp->position->NamaJabatan }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($emp->aktif == 1)
                                                    <span class="badge light badge-primary">Enable</span>
                                                @else
                                                    <span class="badge light badge-danger">Disabled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-success light sharp"
                                                        data-toggle="dropdown">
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
                                                        <a class="dropdown-item" href="{!! url('/pegawai') !!}/{{ $emp->NIP }}">Detail</a>
                                                        <a class="dropdown-item" href="/pegawai/{{ $emp->NIP }}/edit">Edit</a>
                                                        @if ($emp->aktif == 1)
                                                            {{-- Tambahkan ID Form khusus berdasarkan NIP agar JS bisa membedakannya --}}
                                                            <form action="/pegawai/{{ $emp->NIP }}" method="post" id="form-block-{{ $emp->NIP }}">
                                                                @method('put')
                                                                @csrf
                                                                <input type="hidden" name="menu" value="disabled">
                                                                
                                                                {{-- Tombol dikembalikan ke type="button" dan memanggil fungsi JS --}}
                                                                <button type="button" class="dropdown-item" onclick="confirmBlock('{{ $emp->NIP }}')">
                                                                    <i class="fa fa-ban text-danger mr-2"></i>Block
                                                                </button>
                                                            </form>
                                                        @endif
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

    {{-- Script untuk memunculkan Card Peringatan (SweetAlert2) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmBlock(nip) {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Status aktif pegawai akan dinonaktifkan, namun data jabatan dan fungsi tidak akan terhapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Block Pegawai!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika tombol Ya diklik, form disubmit secara otomatis oleh JavaScript
                    document.getElementById('form-block-' + nip).submit();
                }
            });
        }
    </script>
@endsection