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
                        <h4 class="card-title">Keluhan</h4>
                        <a href="{!! url('/keluhan/create') !!}" class="btn btn-primary">Tambah Keluhan</a>
                    </div>
                    <div class="card-body">
                        <form class="mb-4">
                            <div class="form-group row d-flex justify-content-center">
                                <div class="col-lg-4 col-md-5 col-5 mr-1">
                                    <div class="row">
                                        <label class="align-self-center mr-3" for="KodeBarang">Bulan
                                        </label>
                                        <select id="bulan1" name="bulan">
                                            <option value="0">Semua</option>
                                            <option value="01">Januari</option>
                                            <option value="02">Februari</option>
                                            <option value="03">Maret</option>
                                            <option value="04">April</option>
                                            <option value="05">Mei</option>
                                            <option value="06">Juni</option>
                                            <option value="07">Juli</option>
                                            <option value="08">Agustus</option>
                                            <option value="09">September</option>
                                            <option value="10">Oktober</option>
                                            <option value="11">November</option>
                                            <option value="12">Desember</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-5 col-5">
                                    <div class="row">
                                        <label class="align-self-center mr-3" for="KodeBarang">Tahun
                                        </label>
                                        <select id="tahun1" name="tahun">
                                            <option value="0">Semua</option>
                                            @php
                                                $tmp = [];
                                            @endphp
                                            @foreach ($complaints as $comp)
                                                @if (!in_array($comp->CreatedAt->format('Y'), $tmp))
                                                    @php
                                                        $tmp[] = $comp->CreatedAt->format('Y');
                                                    @endphp
                                                    <option value="{{ $comp->CreatedAt->format('Y') }}">
                                                        {{ $comp->CreatedAt->format('Y') }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="example3" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Kode Barang</th>
                                        <th>Nama</th>
                                        <th>Barang</th>
                                        {{-- <th>Lokasi</th> --}}
                                        <th>Detail</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($complaints as $comp)
                                        <tr>
                                            <td>{{ $comp->ID }}</td>
                                            <td>{{ $comp->CreatedAt->format('d-m-Y') }}</td>
                                            <td><a
                                                    href="/inventory-detail/{{ $comp['KodeBarang'] }}">{{ $comp['KodeBarang'] }}</a>
                                            </td>
                                            <td>
                                                @if ($comp->NIP)
                                                    <a
                                                        href="{!! url('/pegawai') !!}/{{ $comp->NIP }}">{{ $comp->employee->Nama }}</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td><a
                                                    href="{!! url('/inventory-detail') !!}/{{ $comp['KodeBarang'] }}">{{ $comp->inventory->NamaBarang }}</a>
                                            </td>
                                            {{-- <td>{{ $comp->inventory->room->Ruangan }}</td> --}}
                                            <td>{{ $comp['Keluhan'] }}</td>
                                            <td>
                                                @if ($comp['Status'] == 1)
                                                    <span class="badge light badge-info">Waiting</span>
                                                @elseif ($comp['Status'] == 2)
                                                    <span class="badge light badge-success">Maintanance</span>
                                                @elseif ($comp['Status'] == 3)
                                                    <span class="badge light badge-primary">Finished</span>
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
                                                        @if ($comp->Status == 1)
                                                            <a class="dropdown-item"
                                                                href="{!! url('/keluhan-pemeliharaan') !!}/{{ $comp->ID }}"><i
                                                                    class="las la-dot-circle mr-3 scale5 text-success"
                                                                    aria-hidden="true"></i>Masukkan
                                                                ke pemeliharaan</a>
                                                            <form action="/keluhan/{{ $comp->ID }}" method="post">
                                                                @method('put')
                                                                @csrf
                                                                <input type="text" class="form-control" id="menu"
                                                                    name="menu" value="selesai" hidden>
                                                                <button class="dropdown-item"><i
                                                                        class="las la-dot-circle mr-3 scale5 text-primary"
                                                                        aria-hidden="true"></i>Selesai</button>
                                                            </form>
                                                            <a class="dropdown-item"
                                                                href="/keluhan/{{ $comp->ID }}/edit">Edit</a>
                                                            <form action="/keluhan/{{ $comp->ID }}" method="post"
                                                                id="del_confirm">
                                                                @method('delete')
                                                                @csrf
                                                                <button class="dropdown-item"
                                                                    onclick="return confirm_del()">Hapus</button>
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
@endsection
