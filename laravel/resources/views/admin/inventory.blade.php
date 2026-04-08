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
                        <strong>Gagal!</strong> {{ Session::get('fail') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Inventory</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Barang</th>
                                        <th>Lokasi</th>
                                        <th>Kategori</th>
                                        <th>Sub Kategori</th>
                                        <th>Pemilik Sekarang</th>
                                        <th>Kualitas</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($inventories as $invent)
                                        <tr>
                                            <td><a
                                                    href="{!! url('/inventory-detail') !!}/{{ $invent['KodeBarang'] }}">{{ $invent['KodeBarang'] }}</a>
                                            </td>
                                            <td><a
                                                    href="{!! url('/inventory-detail') !!}/{{ $invent['KodeBarang'] }}">{{ $invent['NamaBarang'] }}</a>
                                            </td>
                                            <td>{{ $invent->room->Ruangan }}</td>
                                            <td>
                                                @if (fmod($invent['KodeKategori'], 6) == 0)
                                                    <span
                                                        class="badge light badge-secondary">{{ $invent->category->Kategori }}</span>
                                                @elseif (fmod($invent['KodeKategori'], 6) == 1)
                                                    <span
                                                        class="badge light badge-success">{{ $invent->category->Kategori }}</span>
                                                @elseif (fmod($invent['KodeKategori'], 6) == 2)
                                                    <span
                                                        class="badge light badge-info">{{ $invent->category->Kategori }}</span>
                                                @elseif (fmod($invent['KodeKategori'], 6) == 3)
                                                    <span
                                                        class="badge light badge-default">{{ $invent->category->Kategori }}</span>
                                                @elseif (fmod($invent['KodeKategori'], 6) == 4)
                                                    <span
                                                        class="badge light badge-maroon">{{ $invent->category->Kategori }}</span>
                                                @elseif (fmod($invent['KodeKategori'], 6) == 5)
                                                    <span
                                                        class="badge light badge-gtosca">{{ $invent->category->Kategori }}</span>
                                                @endif
                                            <td>{{ $invent->subcategory->SubKategori }}</td>
                                            @if ($invent->PemilikSekarang)
                                                <td><a
                                                        href="{!! url('/pegawai') !!}/{{ $invent->PemilikSekarang }}">{{ $invent->employee->Nama }}</a>
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            <td>
                                                @if ($invent['Kualitas'] == 'Sangat baik')
                                                    <span class="badge light badge-primary">Sangat baik</span>
                                            </td>
                                        @elseif ($invent['Kualitas'] == 'Baik')
                                            <span class="badge light badge-warning">Baik</span></td>
                                        @elseif ($invent['Kualitas'] == 'Kurang baik')
                                            <span class="badge light badge-danger">Kurang baik</span>
                                        @else
                                            <span class="badge light badge-dark">Tidak Berfungsi</span>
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
                                                <a class="dropdown-item"
                                                    href="{!! url('/inventory-detail') !!}/{{ $invent['KodeBarang'] }}">Lihat
                                                    Detail</a>
                                                <a class="dropdown-item"
                                                    href="/inventory/{{ $invent->KodeBarang }}/edit">Edit</a>
                                                @if ($invent->KodeKategori != 6)
                                                    <form class="form-valide1 form_submit"
                                                        action="/inventory/{{ $invent->KodeBarang }}" method="post">
                                                        @method('delete')
                                                        @csrf
                                                        <button type="submit" onclick="return confirmDel()"
                                                            class="dropdown-item">Hapus</button>
                                                    </form>
                                                @else
                                                    <a class="dropdown-item"
                                                        href="/inventory-stock/{{ $invent->KodeBarang }}">Alokasi
                                                        Stock</a>
                                                @endif
                                                {{-- <a class="dropdown-item" href="/uat/{{ $invent->KodeBarang }}">UAT</a> --}}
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
