{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <!-- row -->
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
                        <strong>Gagak!</strong> {{ Session::get('fail') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Permintaan</h4>
                        <a href="{!! url('/kebutuhan/create') !!}" class="btn btn-primary">Tambah Permintaan</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Sub Kategori</th>
                                        <th>Fungsi</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($needs as $nd)
                                        <tr>
                                            <td><a
                                                    href="{!! url('/kebutuhan') !!}/{{ $nd['ID'] }}">{{ $nd['ID'] }}</a>
                                            </td>
                                            <td><a
                                                    href="{!! url('/pegawai') !!}/{{ $nd->NIP }}">{{ $nd->employee->Nama }}</a>
                                            </td>
                                            <td>
                                                @if (fmod($nd['KodeKategori'], 6) == 0)
                                                    <span
                                                        class="badge light badge-secondary">{{ $nd->categories->Kategori }}</span>
                                                @elseif (fmod($nd['KodeKategori'], 6) == 1)
                                                    <span
                                                        class="badge light badge-success">{{ $nd->categories->Kategori }}</span>
                                                @elseif (fmod($nd['KodeKategori'], 6) == 2)
                                                    <span
                                                        class="badge light badge-info">{{ $nd->categories->Kategori }}</span>
                                                @elseif (fmod($nd['KodeKategori'], 6) == 3)
                                                    <span
                                                        class="badge light badge-default">{{ $nd->categories->Kategori }}</span>
                                                @elseif (fmod($nd['KodeKategori'], 6) == 4)
                                                    <span
                                                        class="badge light badge-maroon">{{ $nd->categories->Kategori }}</span>
                                                @elseif (fmod($nd['KodeKategori'], 6) == 5)
                                                    <span
                                                        class="badge light badge-gtosca">{{ $nd->categories->Kategori }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $nd->subCategory->SubKategori }}</td>
                                            <td>{{ $nd->function_->Fungsi }}</td>
                                            <td>{{ $nd->CreatedAt->format('d-m-Y') }}</td>
                                            <td>
                                                @if ($nd['Status'] == 1)
                                                    <span class="badge light badge-warning">Waiting</span>
                                                @elseif ($nd['Status'] == 2)
                                                    <span class="badge light badge-info">Accepted</span>
                                                @elseif ($nd['Status'] == 3)
                                                    <span class="badge light badge-primary">Finished</span>
                                                @elseif ($nd['Status'] == 4)
                                                    <span class="badge light badge-danger">Rejected</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-success light sharp"
                                                        data-toggle="dropdown">
                                                        <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none"
                                                                fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24" />
                                                                <circle fill="#000000" cx="5" cy="12" r="2" />
                                                                <circle fill="#000000" cx="12" cy="12" r="2" />
                                                                <circle fill="#000000" cx="19" cy="12" r="2" />
                                                            </g>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($nd['Status'] != 2 && $nd['Status'] != 3)
                                                            <form action="/kebutuhan/{{ $nd->ID }}" method="post">
                                                                @method('put')
                                                                @csrf
                                                                <input type="text" class="form-control" id="menu"
                                                                    name="menu" value="diterima" hidden>
                                                                <button class="dropdown-item"><i
                                                                        class="las la-dot-circle mr-3 scale5 text-info"
                                                                        aria-hidden="true"></i>Disetujui</button>
                                                            </form>
                                                        @endif
                                                        @if ($nd['Status'] != 4 && $nd['Status'] != 3)
                                                            <form action="/kebutuhan/{{ $nd->ID }}" method="post">
                                                                @method('put')
                                                                @csrf
                                                                <input type="text" class="form-control" id="menu"
                                                                    name="menu" value="ditolak" hidden>
                                                                <button class="dropdown-item"><i
                                                                        class="las la-dot-circle mr-3 scale5 text-danger"
                                                                        aria-hidden="true"></i>Ditolak</button>
                                                            </form>
                                                        @endif
                                                        @if ($nd['Status'] != 3 && $nd['Status'] != 4)
                                                            <form action="/kebutuhan/{{ $nd->ID }}" method="post">
                                                                @method('put')
                                                                @csrf
                                                                <input type="text" class="form-control" id="menu"
                                                                    name="menu" value="selesai" hidden>
                                                                <button class="dropdown-item"><i
                                                                        class="las la-dot-circle mr-3 scale5 text-primary"
                                                                        aria-hidden="true"></i>Selesai di proses</button>
                                                            </form>
                                                        @endif
                                                        <a class="dropdown-item"
                                                            href="{!! url('/kebutuhan') !!}/{{ $nd['ID'] }}">Lihat
                                                            Detail</a>
                                                        <a class="dropdown-item"
                                                            href="/kebutuhan/{{ $nd->ID }}/edit">Edit</a>
                                                        <form action="/kebutuhan/{{ $nd->ID }}" id="del_confirm"
                                                            method="post">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="dropdown-item"
                                                                onclick="return confirm_del()">Hapus</button>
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
@endsection
