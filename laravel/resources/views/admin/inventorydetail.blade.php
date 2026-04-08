{{-- Extends layout --}}
@extends('admin.layout.default')
@section('inventory', 'mm-active')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Inventory</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $inventory['KodeBarang'] }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-5 col-lg-6 col-md-6 col-xxl-5">
                                @if ($inventory['Foto'])
                                    <img class="img-fluid" src="{{ asset('storage/' . $inventory['Foto']) }}"
                                        alt="">
                                @else
                                    <img class="img-fluid" src="{{ asset('images/default.jpg') }}" alt="">
                                @endif
                            </div>
                            <div class="col-xl-7 col-lg-6 col-md-6 col-xxl-7 col-sm-12 mt-3 mt-lg-0 pb-0">
                                <div class="new-arrival-content pr">
                                    <h4>{{ $inventory['NamaBarang'] }}</h4>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Kode Barang
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $inventory['KodeBarang'] }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Kategori
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            @if (fmod($inventory['KodeKategori'], 6) == 0)
                                                <p><span
                                                        class="badge light badge-secondary">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @elseif (fmod($inventory['KodeKategori'], 6) == 1)
                                                <p><span
                                                        class="badge light badge-success">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @elseif (fmod($inventory['KodeKategori'], 6) == 2)
                                                <p><span
                                                        class="badge light badge-info">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @elseif (fmod($inventory['KodeKategori'], 6) == 3)
                                                <p><span
                                                        class="badge light badge-default">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @elseif (fmod($inventory['KodeKategori'], 6) == 4)
                                                <p><span
                                                        class="badge light badge-maroon">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @elseif (fmod($inventory['KodeKategori'], 6) == 5)
                                                <p><span
                                                        class="badge light badge-gtosca">{{ $inventory->category->Kategori }}</span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Sub Kategori
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $inventory->subcategory->SubKategori }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Merk/Type
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $inventory->Merk }}</span>
                                        </div>
                                    </div>
                                    @if ($inventory->KodeKategori != 6)
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Serial Number
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $inventory->SerialNumber }}</span>
                                            </div>
                                        </div>

                                        {{-- INI TAMBAHAN BARIS NO BMN --}}
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">No. BMN
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $inventory->NoBMN ?? '-' }}</span>
                                            </div>
                                        </div>

                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Warna
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $inventory->Warna }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($inventory->KodeKategori == 6)
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Stock
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $inventory->Stock }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Lokasi
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $inventory->room->Ruangan }}</span>
                                        </div>
                                    </div>
                                    @if ($inventory->KodeKategori != 6)
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Pemilik Sekarang
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">
                                                    @if ($inventory->PemilikSekarang)
                                                        <a
                                                            href="{!! url('/pegawai') !!}/{{ $inventory->PemilikSekarang }}">{{ $inventory->employee->Nama }}</a>
                                                    @else
                                                        -
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Kualitas
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">
                                                @if ($inventory['Kualitas'] == 'Sangat baik')
                                                    <span class="badge light badge-primary">Sangat baik</span>
                                                @elseif ($inventory['Kualitas'] == 'Baik')
                                                    <span class="badge light badge-warning">Baik</span>
                                                @elseif ($inventory['Kualitas'] == 'Kurang baik')
                                                    <span class="badge light badge-danger">Kurang baik</span>
                                                @else
                                                    <span class="badge light badge-dark">Tidak Berfungsi</span>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    @if ($inventory->KodeKategori != 6)
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Id Pengadaan
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item"><a
                                                        href="{!! url('/pengadaan') !!}/{{ $inventory->IdPengadaan }}">{{ $inventory->IdPengadaan }}</a></span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            @if ($inventory->StatusAktif == 1)
                                                <div class="col-lg-4 col-md-4 col-6">
                                                    <p class="f-w-500">Tanggal Pengadaan
                                                        <span class="d-none d-block pull-right">:</span>
                                                    </p>
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                    <span class="item">
                                                        {{ $inventory->procurement->TanggalPengadaan->format('d-m-Y') }}
                                                    </span>
                                                </div>
                                            @else
                                                <div class="col-lg-4 col-md-4 col-6">
                                                    <p class="f-w-500">Tanggal Rusak
                                                        <span class="d-none d-block pull-right">:</span>
                                                    </p>
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                    <span class="item">
                                                        {{ $inventory->TanggalRusak->format('d-m-Y') }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-4 col-md-4 col-6">
                                                <p class="f-w-500">Kelengkapan
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-6 mb-1">
                                                <span class="item">
                                                    @if ($inventory['uat_tdksesuai'])
                                                        {{ $inventory['uat_tdksesuai'] }}
                                                    @else
                                                        Lengkap
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                    <p class="text-content">{{ $inventory['Catatan'] }}</p>
                                    <div class="shopping-cart mt-3">
                                        <a class="btn btn-primary" href="#" data-toggle="modal"
                                            data-target="#qrcode"><i class="fa fa-qrcode" aria-hidden="true"></i></a>
                                        <div class="modal fade" id="qrcode">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body text-center">
                                                        <div id="sticker" class="sticker">
                                                            <table class="bast">
                                                                <colgroup>
                                                                    <col width="20%">
                                                                    <col width="40%">
                                                                    <col width="40%">
                                                                </colgroup>
                                                                <thead>
                                                                    <tr>
                                                                        <th><img class="logo"
                                                                                src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('/images/bps.png'))) }}">
                                                                        </th>
                                                                        <th colspan="2">
                                                                            <p>BADAN PUSAT STATISTIK</p>
                                                                            <p>{{ $inventory->KodeBarang }}.{{ $inventory->procurement->TanggalPengadaan->format('Y') }}
                                                                            </p>
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td colspan="2">
                                                                            <p>{{ $inventory->NamaBarang }}</p>
                                                                            <p>Merk:
                                                                                {{ $inventory->Merk }}
                                                                            </p>
                                                                        </td>
                                                                        <td>
                                                                            {!! QrCode::size(75)->generate('http://127.0.0.1:8000/inventory-detail/' . $inventory->KodeBarang) !!}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <input type="text" class="form-control" id="KodeBarangi"
                                                            name="KodeBarangi" value="{{ $inventory['KodeBarang'] }}"
                                                            hidden>
                                                        <button class="btn btn-primary mt-2"
                                                            onclick="doCapture()">Download
                                                            Gambar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="btn btn-primary" href="/inventory/{{ $inventory->KodeBarang }}/edit"><i
                                                class="fa fa-pencil-square-o"></i></a>
                                        
                                        <a class="btn btn-success" target="_blank" href="/inventory/{{ $inventory->KodeBarang }}/kartu-kendali" title="Cetak Kartu Kendali">
                                            <i class="fa fa-print"></i>
                                        </a>

                                        @if ($inventory->KodeKategori != 6)
                                            <form action="/inventory/{{ $inventory->KodeBarang }}" method="post"
                                                class="d-inline form_submit">
                                                @method('delete')
                                                @csrf
                                                <button type="button" class="btn btn-danger"
                                                    onclick="return confirmDel()"><i class="fa fa-trash"></i></button>
                                            </form>
                                        @else
                                            <a class="btn btn-primary"
                                                href="/inventory-stock/{{ $inventory->KodeBarang }}"><i
                                                    class="las la-cog"></i> Stock</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block pb-0 border-0">
                        <div class="card-action card-tabs mt-3 mt-sm-0 mt-3 mb-sm-0 mb-3 mt-sm-0 mr-0 mr-md-5">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#Spek" role="tab">
                                        Spesifikasi
                                    </a>
                                </li>
                                @if ($inventory->KodeKategori != 6)
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#Pemilik" role="tab">
                                            Pemilik
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#Pemeliharaan" role="tab">
                                            Pemeliharaan
                                        </a>
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#Stock" role="tab">
                                            History Stock
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="DZ_W_TimeLine1"
                            class="tab-content dz-scroll height400 row d-flex justify-content-center">
                            <div class="tab-pane fade show active col-xl-12" id="Spek" role="tabpanel">
                                <div class="new-arrival-content pr">
                                    @foreach ($specs as $sp)
                                        @if ($sp->IdPengadaan == $inventory->IdPengadaan)
                                            <div class="row mb-1">
                                                <div class="col-lg-3 col-md-4 col-6">
                                                    <p class="f-w-500">{{ $sp->Nama }}
                                                        <span class="d-none d-block pull-right">:</span>
                                                    </p>
                                                </div>
                                                <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                    <span class="item">{{ $sp->Spek }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-xl-4 tab-pane fade" id="Pemilik" role="tabpanel">
                                <div class="widget-timeline style-1 ml-3">
                                    <ul class="timeline">
                                        @php
                                            setlocale(LC_ALL, 'IND');
                                            $colour = 0;
                                        @endphp
                                        @foreach ($owners as $ow)
                                            <li>
                                                @if (fmod($colour, 5) == 0)
                                                    @php $theme = 'primary'; @endphp
                                                @elseif (fmod($colour, 5) == 1)
                                                    @php $theme = 'info'; @endphp
                                                @elseif (fmod($colour, 5) == 2)
                                                    @php $theme = 'dark'; @endphp
                                                @elseif (fmod($colour, 5) == 3)
                                                    @php $theme = 'success'; @endphp
                                                @elseif (fmod($colour, 5) == 4)
                                                    @php $theme = 'warning'; @endphp
                                                @endif
                                                <div class="timeline-badge {{ $theme }}"></div>
                                                <a class="timeline-panel text-muted"
                                                    href="{!! url('/history') !!}/{{ $ow->ID }}">
                                                    <span>{{ strftime('%e %B %Y', $ow->CreatedAt->getTimestamp()) }}</span>
                                                    @if ($ow->PemilikBaru)
                                                        <h6 class="mb-0">{{ $ow->employee1->Nama }} <i
                                                                class="text-{{ $theme }}"><small>{{ $ow->employee1->NIP }}</small></i>
                                                        </h6>
                                                    @else
                                                        <h6 class="mb-0 text-{{ $theme }}"><small>Tidak ada</small>
                                                        </h6>
                                                    @endif
                                                </a>
                                            </li>
                                            @php $colour++; @endphp
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-5 tab-pane fade" id="Pemeliharaan" role="tabpanel">
                                <div class="widget-timeline">
                                    <ul class="timeline">
                                        @php $colour = 0; @endphp
                                        @if (count($mains) != 0)
                                            @foreach ($mains as $ma)
                                                <li>
                                                    @if (fmod($colour, 5) == 0)
                                                        @php $theme = 'primary'; @endphp
                                                    @elseif (fmod($colour, 5) == 1)
                                                        @php $theme = 'info'; @endphp
                                                    @elseif (fmod($colour, 5) == 2)
                                                        @php $theme = 'success'; @endphp
                                                    @elseif (fmod($colour, 5) == 3)
                                                        @php $theme = 'warning'; @endphp
                                                    @elseif (fmod($colour, 5) == 4)
                                                        @php $theme = 'dark'; @endphp
                                                    @endif
                                                    <div class="timeline-badge {{ $theme }}"></div>
                                                    <a class="timeline-panel text-muted"
                                                        href="{!! url('/pemeliharaan') !!}/{{ $ma->ID }}">
                                                        <span>{{ strftime('%e %B %Y', $ma->TanggalMulai->getTimestamp()) }}
                                                            -
                                                            @if ($ma->TanggalSelesai)
                                                                {{ strftime('%e %B %Y', $ma->TanggalSelesai->getTimestamp()) }}
                                                            @else
                                                                <strong class="text-{{ $theme }}">belum
                                                                    selesai</strong>
                                                            @endif
                                                        </span>
                                                        <p class="mb-0">{{ $ma->CatatanPemeliharaan }}</p>
                                                    </a>
                                                </li>
                                                @php $colour++; @endphp
                                            @endforeach
                                        @else
                                            <p class="text-center">Belum ada pemeliharaan</p>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-5 tab-pane fade col-xl-11" id="Stock" role="tabpanel">
                                <table id="example" class="display">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Uraian</th>
                                            <th>Tanggal</th>
                                            <th>Tipe</th>
                                            <th>Jumlah</th>
                                            <th>Stock Akhir</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $no = 0; @endphp
                                        @foreach ($stocks as $st)
                                            <tr>
                                                <td>@php $no++; @endphp {{ $no }}</td>
                                                @if ($st->Tipe == 'I')
                                                    <td><a
                                                            href="/pengadaan/{{ $st->IdPengadaan }}">{{ $st->procurement->Nama }}</a>
                                                    </td>
                                                @elseif ($st->Tipe == 'O')
                                                    <td>
                                                        <div>{{ $st->function_->Fungsi }}</div>
                                                        <span class="fs-12"><a
                                                                href="/pegawai/{{ $st->Penerima }}">({{ $st->employee->Nama }})</a></span>
                                                    </td>
                                                @else
                                                    <td>Hilang/rusak</td>
                                                @endif
                                                <td>{{ $st->CREATED_AT->format('d-m-Y') }}</td>
                                                @if ($st->Tipe == 'I')
                                                    <td><span class="badge light badge-info">In</span></td>
                                                @else
                                                    <td><span class="badge light badge-warning">Out</span></td>
                                                @endif
                                                <td>{{ $st->Jumlah }}</td>
                                                <td>{{ $st->StockAkhir }}</td>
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
    </div>
@endsection