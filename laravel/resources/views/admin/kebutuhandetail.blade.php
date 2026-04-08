{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Permintaan</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $needs['ID'] }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-11 mt-lg-0">
                                <div class="product-detail-content">
                                    <!--Product details-->
                                    <div class="new-arrival-content pr">
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <h4 class="f-w-500">Kategori Barang
                                                    <span class="d-none d-block pull-right">:</span>
                                                </h4>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <h4 class="item">
                                                    @if (fmod($needs['KodeKategori'], 6) == 0)
                                                        <span
                                                            class="badge light badge-secondary">{{ $needs->categories->Kategori }}</span>
                                                    @elseif (fmod($needs['KodeKategori'], 6) == 1)
                                                        <span
                                                            class="badge light badge-success">{{ $needs->categories->Kategori }}</span>
                                                    @elseif (fmod($needs['KodeKategori'], 6) == 2)
                                                        <span
                                                            class="badge light badge-info">{{ $needs->categories->Kategori }}</span>
                                                    @elseif (fmod($needs['KodeKategori'], 6) == 3)
                                                        <span
                                                            class="badge light badge-default">{{ $needs->categories->Kategori }}</span>
                                                    @elseif (fmod($needs['KodeKategori'], 6) == 4)
                                                        <span
                                                            class="badge light badge-maroon">{{ $needs->categories->Kategori }}</span>
                                                    @elseif (fmod($needs['KodeKategori'], 6) == 5)
                                                        <span
                                                            class="badge light badge-gtosca">{{ $needs->categories->Kategori }}</span>
                                                    @endif
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Subkategori
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $needs->subcategory->SubKategori }}</span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Nama Pemohon
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item"><a
                                                        href="{!! url('/pegawai') !!}/{{ $needs->NIP }}">{{ $needs->employee->Nama }}</a></span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Unit Fungsi
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $needs->Function_->Fungsi }}</span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Tanggal Permintaan
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span
                                                    class="item">{{ $needs->CreatedAt->format('d-m-Y') }}</span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Status
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item">
                                                    @if ($needs['Status'] == 1)
                                                        <span class="badge light badge-warning">Waiting</span>
                                                    @elseif ($needs['Status'] == 2)
                                                        <span class="badge light badge-info">Accepted</span>
                                                    @elseif ($needs['Status'] == 3)
                                                        <span class="badge light badge-primary">Finished</span>
                                                    @elseif ($needs['Status'] == 4)
                                                        <span class="badge light badge-danger">Rejected</span>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Alasan Permintaan
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $needs['Alasan'] }}</span>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Catatan/Detail Barang
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-6 mb-1">
                                                <span class="item">{{ $needs['CatatanBarang'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-1">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-light light sharp" data-toggle="dropdown">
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
                                        @if ($needs['Status'] != 2 && $needs['Status'] != 3)
                                            <form action="/kebutuhan/{{ $needs->ID }}" method="post">
                                                @method('put')
                                                @csrf
                                                <input type="text" class="form-control" id="menu" name="menu"
                                                    value="diterima" hidden>
                                                <button class="dropdown-item"><i
                                                        class="las la-dot-circle mr-3 scale5 text-info"
                                                        aria-hidden="true"></i>Disetujui</button>
                                            </form>
                                        @endif
                                        @if ($needs['Status'] != 4 && $needs['Status'] != 3)
                                            <form action="/kebutuhan/{{ $needs->ID }}" method="post">
                                                @method('put')
                                                @csrf
                                                <input type="text" class="form-control" id="menu" name="menu"
                                                    value="ditolak" hidden>
                                                <button class="dropdown-item"><i
                                                        class="las la-dot-circle mr-3 scale5 text-danger"
                                                        aria-hidden="true"></i>Ditolak</button>
                                            </form>
                                        @endif
                                        @if ($needs['Status'] != 3 && $needs['Status'] != 4)
                                            <form action="/kebutuhan/{{ $needs->ID }}" method="post">
                                                @method('put')
                                                @csrf
                                                <input type="text" class="form-control" id="menu" name="menu"
                                                    value="selesai" hidden>
                                                <button class="dropdown-item"><i
                                                        class="las la-dot-circle mr-3 scale5 text-primary"
                                                        aria-hidden="true"></i>Selesai di proses</button>
                                            </form>
                                        @endif
                                        <a class="dropdown-item" href="/kebutuhan/{{ $needs->ID }}/edit">Edit</a>
                                        <form action="/kebutuhan/{{ $needs->ID }}" id="del_confirm" method="post">
                                            @method('delete')
                                            @csrf
                                            <button class="dropdown-item" onclick="return confirm_del()">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header pb-0 border-0">
                        <h4 class="text-black fs-20 card-title">Proposal Permintaan</h4>
                    </div>
                    <div class="card-body">
                        @if ($needs->Dokumen)
                            <iframe height="800" width="900" src="{{ asset('storage/' . $needs->Dokumen) }}"></iframe>
                        @else
                            <p class="text-center">Tidak ada proposal</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
