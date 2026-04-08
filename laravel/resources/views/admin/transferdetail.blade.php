{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <!-- row -->
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">History</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $trans->ID }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-12">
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
                    <div class="card-body pb-1">
                        <div class="media mb-3 d-md-flex d-block">
                            <a href="{!! url('/inventory-detail') !!}/{{ $trans['KodeBarang'] }}"><img
                                    class="rounded mr-3 mb-md-0 mb-3"
                                    src="{{ asset('storage/' . $trans->inventory->Foto) }}" alt=""
                                    width="130"></a>
                            <div class="media-body col-lg-6 pl-0">
                                <h4 class="text-primary">{{ $trans->inventory->NamaBarang }}</h4>
                                <div class="d-flex mb-3 align-items-center">
                                    @if ($trans->PemilikSebelumnya)
                                        <a href="{!! url('/pegawai') !!}/{{ $trans->PemilikSebelumnya }}">
                                            <img src="{{ asset('images/profil-default.jpg') }}" alt=""
                                                width="30" class="rounded-circle mr-2">
                                            <span class="fs-14 text-black font-w500">
                                                {{ $trans->employee->Nama }}
                                            </span>
                                        </a>
                                    @else
                                        Tidak ada
                                    @endif
                                    <i class="las la-angle-double-right scale5 mr-3 ml-3 text-dark"></i>
                                    @if ($trans->PemilikBaru)
                                        <a href="{!! url('/pegawai') !!}/{{ $trans->PemilikBaru }}">
                                            <img src="{{ asset('images/profil-default.jpg') }}" alt=""
                                                width="30" class="rounded-circle mr-2">
                                            <span class="fs-14 text-black font-w500">
                                                {{ $trans->employee1->Nama }}
                                            </span>
                                        </a>
                                    @else
                                        Tidak ada
                                    @endif
                                </div>
                                <ul>
                                    <li class="fs-14 mb-md-0 mb-3">Tanggal Transaksi :
                                        {{ $trans->CreatedAt->format('d-m-Y') }}</li>
                                </ul>
                                {{-- <h6 class="fs-16 font-w600"><a href="{!! url('/ecom-product-detail'); !!}"
                                    class="text-black">{{ $main->inventory->NamaBarang }}</a></h6>
                            <ul>
                                <li class="fs-14 mb-md-0 mb-3">Tempat Pemeliharaan/Service :
                                    {{ $main->TempatPemeliharaan }}</li>
                                <li class="fs-14 mb-md-0 mb-3 mt-2">Catatan :
                                    {{ $main->CatatanPemeliharaan }}</li>
                            </ul> --}}
                            </div>
                            {{-- <ul class="m-md-auto mt-2 pr-4">
                            <li class="mb-2 text-nowrap"><i class="las la-calendar-times scale5 mr-3"></i><span
                                    class="fs-14 text-black text-nowrap font-w500">{{ $main->TanggalMulai->format('Y-m-d') }}</span>
                        </li>
                        <li class="mb-2 text-nowrap"><i class="las la-calendar-check scale5 mr-3 text-success"></i><span
                                class="text-nowrap fs-14 text-black font-w500">
                                @if ($main->TanggalSelesai)
                                {{ $main->TanggalSelesai }}
                                @else
                                Belum selesai
                                @endif
                            </span></li>
                        <li class="text-nowrap"><i class="las la-money-bill-wave mr-3 scale5"
                                aria-hidden="true"></i><span
                                class="text-nowrap fs-14 text-black font-w500">{{ $main->Harga }}</span></li>
                        </ul> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block pb-0 border-0">
                        <div class="mr-auto pr-3 mb-sm-0 mb-3">
                            <h4 class="text-black fs-20">Berita Acara Serah Terima</h4>
                        </div>
                        <div class="card-action card-tabs mt-3 mt-sm-0 mt-3 mb-sm-0 mb-3 mt-sm-0 mr-0 mr-md-5">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    @if ($trans->SuratBastTtd)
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
                            @if ($trans->SuratBastTtd)
                                <div class="tab-pane fade" id="belum" role="tabpanel">
                                @else
                                    <div class="tab-pane fade show active" id="belum" role="tabpanel">
                            @endif
                            <iframe height="800" class="col-12"
                                src="{{ asset('storage/' . $trans->SuratBast) }}"></iframe>
                        </div>
                        @if ($trans->SuratBastTtd)
                            <div class="tab-pane fade  show active" id="sudah" role="tabpanel">
                            @else
                                <div class="tab-pane fade" id="sudah" role="tabpanel">
                        @endif
                        @if ($trans->SuratBastTtd)
                            <iframe height="800" class="col-12"
                                src="{{ asset('storage/' . $trans->SuratBastTtd) }}"></iframe>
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
                                            <form action="/history-surat/{{ $trans->ID }}" method="post"
                                                class="d-inline">
                                                @method('put')
                                                @csrf
                                                <div class="col ml-auto text-center">
                                                    <input type="text" name="IdHist" id="IdHist"
                                                        value="{{ $trans->ID }}" hidden>
                                                    <input type="text" name="OldSuratTtd" id="OldSuratTtd"
                                                        value="{{ $trans->SuratBastTtd }}" hidden>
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
                            <form action="/history-surat/{{ $trans->ID }}" method="post" class="d-inline">
                                @method('put')
                                @csrf
                                <div class="col ml-auto text-center">
                                    {{-- <button type="button" class="btn btn-sm btn-primary mb-1">Upload Surat
                                        Pengadaan</button> --}}
                                    <input type="text" name="IdHist" id="IdHist" value="{{ $trans->ID }}"
                                        hidden>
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
        FilePond.registerPlugin(FilePondPluginFileValidateType);
        FilePond.create(document.querySelector('input[id="SuratTtd"]'), {
            acceptedFileTypes: ['application/pdf'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
        });
        var IdHist = document.getElementById("IdHist").value;

        FilePond.setOptions({
            server: {
                url: "/history-filepond/" + IdHist,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                }
            }
        });
        // FilePond.create(document.querySelector('input[id="SuratTtd"]'));
    </script>
@endsection
