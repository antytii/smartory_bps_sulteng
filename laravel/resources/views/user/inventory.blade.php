{{-- Extends layout --}}
@extends('user.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <div class="col-12">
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
                                            </td>
                                            <td>{{ $invent->subcategory->SubKategori }}</td>
                                            @if ($invent->PemilikSekarang)
                                                <td>{{ $invent->employee->Nama }}</td>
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
