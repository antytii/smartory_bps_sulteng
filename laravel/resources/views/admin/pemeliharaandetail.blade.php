{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <!-- row -->
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Pemeliharaan</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $main->ID }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0 border-0">
                        {{-- <div class="mr-auto pr-3 mb-sm-0 mb-3"> --}}
                        <h4 class="text-black fs-20 card-title">Detail Pemeliharaan Barang</h4>
                        {{-- </div> --}}
                        <div class="d-flex shopping-cart text-right">
                            <a class="btn btn-info mr-2" href="/pemeliharaan/{{ $main->ID }}/edit"><i
                                    class="fa fa-pencil-square-o"></i></a>
                            <form action="/pemeliharaan/{{ $main->ID }}" method="post" id="del_confirm">
                                @method('delete')
                                @csrf
                                <button class="btn btn-danger" onclick="return confirm_del()"><i
                                        class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body pb-4">
                        <div class="media mb-3 pb-3 d-md-flex d-block">
                            <a href="{!! url('/inventory-detail') !!}/{{ $main->KodeBarang }}"><img class="rounded mr-3 mb-md-0 mb-3"
                                    src="{{ asset('storage/' . $main->inventory->Foto) }}" alt=""
                                    width="130"></a>
                            <div class="media-body col-lg-6 pl-0">
                                <div class="d-flex mb-3 align-items-center">
                                    <img src="{{ asset('images/profil-default.jpg') }}" alt="" width="30"
                                        class="rounded-circle mr-2">
                                    <span class="fs-14 text-black font-w500">
                                        @if ($main->inventory->PemilikSekarang)
                                            <a
                                                href="{!! url('/pegawai') !!}/{{ $main->inventory->PemilikSekarang }}">{{ $main->inventory->employee->Nama }}</a>
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                                <div class="new-arrival-content pr">
                                    <h6 class="fs-16 font-w600"><a href="{!! url('/inventory-detail') !!}/{{ $main->KodeBarang }}"
                                            class="text-black">{{ $main->inventory->NamaBarang }}</a></h6>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Tempat Service
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $main->TempatPemeliharaan }}</span>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-4 col-md-4 col-6">
                                            <p class="f-w-500">Catatan
                                                <span class="d-none d-block pull-right">:</span>
                                            </p>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-6 mb-1">
                                            <span class="item">{{ $main->CatatanPemeliharaan }}</span>
                                        </div>
                                    </div>
                                </div>
                                {{-- <ul>
                                    <li class="fs-14 mb-md-0 mb-3">Tempat Pemeliharaan/Service :
                                        {{ $main->TempatPemeliharaan }}</li>
                                    <li class="fs-14 mb-md-0 mb-3 mt-2">Catatan :
                                        {{ $main->CatatanPemeliharaan }}</li>
                                </ul> --}}
                            </div>
                            <ul class="m-md-auto mt-2 pr-4">
                                <li class="mb-2 text-nowrap"><i class="las la-calendar-times scale5 mr-3"></i><span
                                        class="fs-14 text-black text-nowrap font-w500">{{ $main->TanggalMulai->format('d-m-Y') }}</span>
                                </li>
                                <li class="mb-2 text-nowrap"><i
                                        class="las la-calendar-check scale5 mr-3 text-success"></i><span
                                        class="text-nowrap fs-14 text-black font-w500">
                                        @if ($main->TanggalSelesai)
                                            {{ $main->TanggalSelesai->format('d-m-Y') }}
                                        @else
                                            Belum selesai
                                        @endif
                                    </span></li>
                                <li class="text-nowrap"><i class="las la-money-bill-wave mr-3 scale5"
                                        aria-hidden="true"></i><span
                                        class="text-nowrap fs-14 text-black font-w500">{{ $main->Harga }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block pb-0 border-0">
                        <div class="mr-auto pr-3 mb-sm-0 mb-3">
                            <h4 class="text-black fs-20">Nota Pemeliharaan</h4>
                        </div>
                    </div>
                    <div class="card-body pb-4">
                        @if ($main->Nota)
                            <iframe height="800" class="col-12" src="{{ asset('storage/' . $main->Nota) }}"></iframe>
                        @else
                            <p class="text-center">Tidak ada nota</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
