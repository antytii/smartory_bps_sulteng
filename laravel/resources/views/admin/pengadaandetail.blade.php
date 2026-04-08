{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <!-- row -->
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Pengadaan</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $proc->ID }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-lg-12">
                @if (Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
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
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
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
                    <div class="card-header pb-0 border-0">
                        {{-- <div class="col-8"> --}}
                        <h4 class="text-black fs-20 card-title">{{ $proc->Nama }}</h4>
                        <div class="col-4 shopping-cart text-right">
                            @if ($proc['Jumlah'] > $proc['JumlahIn'])
                                @if ($proc->KodeKategori != 6)
                                    <a class="btn btn-sm btn-primary mb-1"
                                        href="/inventory-tambah/{{ $proc->ID }}">Quality Check :
                                        {{ $proc->Jumlah - $proc->JumlahIn }}</a>
                                @endif
                                <a class="btn btn-sm btn-info mb-1" href="/pengadaan/{{ $proc['ID'] }}/edit"><i
                                        class="fa fa-pencil-square-o"></i></a>
                            @else
                                <button class="btn btn-sm btn-primary mb-1" href="/inventory-tambah" disabled>Quality
                                    Check :
                                    {{ $proc->Jumlah - $proc->JumlahIn }}</button>
                            @endif
                            @if ($proc['JumlahIn'] == 0)
                                <form action="/pengadaan/{{ $proc->ID }}" method="post" class="d-inline"
                                    id="del_confirm">
                                    @method('delete')
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-danger mb-1"
                                        onclick="return confirm_del()"><i class="fa fa-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!--Tab slider End-->
                            <div class="col">
                                <!--Product details-->
                                <div class="new-arrival-content pr">
                                    <p class="price">{{ $proc->category->Kategori }}</p>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Subkategori
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->subCategory->SubKategori }}</span>
                                        </div>
                                    </div>
                                    @if ($proc->KodeKategori == 6)
                                        <div class="row mb-1">
                                            <div class="col-lg-3 col-md-4 col-6">
                                                <p class="f-w-500">Inventory
                                                    <span class="d-none d-block pull-right">:</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-4 col-md-8 col-6 mb-1">
                                                <span class="item"><a
                                                        href="/inventory-detail/{{ $proc->KodeBarang }}">[{{ $proc->KodeBarang }}]
                                                        {{ $proc->inventory->NamaBarang }}</a></span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Jumlah Barang
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->Jumlah }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Satuan
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->Satuan }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Harga Satuan
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->HargaSatuan }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Harga Full
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->Harga }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Supplier
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->Supplier }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Kontak Supplier
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->ContSupplier }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <p class="f-w-500">Tanggal Pengadaan
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-4 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $proc->TanggalPengadaan->format('d-m-Y') }}</span>
                                        </div>
                                    </div>
                                    <p class="text-content">
                                        @if ($proc->Catatan)
                                            {{ $proc->Catatan }}
                                        @else
                                            ---
                                        @endif
                                    </p>
                                    {{-- <p>Subkategori: <span class="item"> {{ $proc->subCategory->SubKategori }}
                                    </p>
                                    <p>Jumlah Barang: <span class="item"> {{ $proc->Jumlah }}</span></p>
                                    <p>Harga Satuan: <span class="item"> {{ $proc->HargaSatuan }}</span></p>
                                    <p>Harga Full: <span class="item"> {{ $proc->Harga }}</span></p>
                                    <p>Supplier: <span class="item"> {{ $proc->Supplier }}</span></p>
                                    <p>Kontak Supplier: <span class="item"> {{ $proc->ContSupplier }}</span>
                                    </p>
                                    <p>Tanggal Pengadaan:&nbsp;&nbsp;
                                        <span class="badge badge-success light">{{ $proc->TanggalPengadaan }}</span>
                                    </p>
                                    <p class="text-content">
                                        @if ($proc->Catatan)
                                            {{ $proc->Catatan }}
                                        @else
                                            ---
                                        @endif
                                    </p> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block pb-0 border-0">
                        <div class="mr-auto pr-3 mb-sm-0 mb-3">
                            <h4 class="text-black fs-20">Surat Pengadaan</h4>
                        </div>
                        <div class="card-action card-tabs mt-3 mt-sm-0 mt-3 mb-sm-0 mb-3 mt-sm-0 mr-0 mr-md-5">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    @if ($proc->SuratTtd)
                                        <a class="nav-link" data-toggle="tab" href="#belum" role="tab">
                                            Belum di ttd
                                        </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#sudah" role="tab">
                                    @else
                                        <a class="nav-link active" data-toggle="tab" href="#belum" role="tab">
                                            Belum di ttd
                                        </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#sudah" role="tab">
                                        @endif
                                        Sudah di ttd
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body pb-4">
                        <div class="tab-content">
                            @if ($proc->SuratTtd)
                                <div class="tab-pane fade" id="belum" role="tabpanel">
                                @else
                                    <div class="tab-pane fade show active" id="belum" role="tabpanel">
                            @endif
                            <iframe height="800" class="col-12" src="{{ asset('storage/' . $proc->Surat) }}"></iframe>
                        </div>
                        @if ($proc->SuratTtd)
                            <div class="tab-pane fade  show active" id="sudah" role="tabpanel">
                            @else
                                <div class="tab-pane fade" id="sudah" role="tabpanel">
                        @endif
                        @if ($proc->SuratTtd)
                            <iframe height="800" class="col-12"
                                src="{{ asset('storage/' . $proc->SuratTtd) }}"></iframe>
                            <div class="pt-2 pb-2">
                                <a class="text-primary" href="javascript:void(0);" data-toggle="modal" style="text"
                                    data-target="#addNewLetter"><u>Ganti Surat Pengadaan</u></a>
                            </div>
                            <div class="modal fade" id="addNewLetter">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Ganti Surat Pengadaan</h5>
                                            <button type="button" class="close"
                                                data-dismiss="modal"><span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="/pengadaan-surat/{{ $proc->ID }}" method="post"
                                                class="d-inline">
                                                @method('put')
                                                @csrf
                                                <div class="col ml-auto text-center">
                                                    <input type="text" name="IdPengadaan" id="IdPengadaan"
                                                        value="{{ $proc->ID }}" hidden>
                                                    <input type="text" name="OldSuratTtd" id="OldSuratTtd"
                                                        value="{{ $proc->SuratTtd }}" hidden>
                                                    <input type="file" name="SuratTtd" id="SuratTtd">
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col ml-auto text-center">
                                                        <button type="submit" class="btn btn-light">Ganti</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <form action="/pengadaan-surat/{{ $proc->ID }}" method="post" class="d-inline">
                                @method('put')
                                @csrf
                                <div class="col ml-auto text-center">
                                    {{-- <button type="button" class="btn btn-sm btn-primary mb-1">Upload Surat
                                        Pengadaan</button> --}}
                                    <input type="text" name="IdPengadaan" id="IdPengadaan"
                                        value="{{ $proc->ID }}" hidden>
                                    <input type="file" name="SuratTtd" id="SuratTtd">
                                </div>
                                <div class="form-group row">
                                    <div class="col ml-auto text-center">
                                        <button type="submit" class="btn btn-light">Tambah</button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
    <script>
        // const inputElement = document.querySelector('input[id="SuratTtd"]');

        // // Create a FilePond instance
        // const pond = FilePond.create(inputElement);
        // FilePond.setOptions({
        //     server: '/pengadaan-filepond',
        // })
        // console.log(pond.files);
        // const inputElement = document.querySelector('input[id="SuratTtd"]');
        // const pond = FilePond.create(inputElement);
        FilePond.registerPlugin(FilePondPluginFileValidateType);
        FilePond.create(document.querySelector('input[id="SuratTtd"]'), {
            acceptedFileTypes: ['application/pdf'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    // Do custom type detection here and return with promise

                    resolve(type);
                }),
        });
        var IdPengadaan = document.getElementById("IdPengadaan").value;

        FilePond.setOptions({
            server: {
                url: "/pengadaan-filepond/" + IdPengadaan,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                }
            }
        });
        // FilePond.create(document.querySelector('input[id="SuratTtd"]'));
    </script>
@endsection
