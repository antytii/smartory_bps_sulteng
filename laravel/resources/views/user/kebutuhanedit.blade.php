{{-- Extends layout --}}
@extends('user.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Permintaan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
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
                        <h4 class="card-title">Edit Permintaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide6" action="/kebutuhan/{{ $needs1->ID }}" method="post"
                                enctype="multipart/form-data">
                                @method('put')
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <input type="text" class="form-control" id="menu" name="menu" value="edit" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeKategori1">Kategori Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeKategori1" name="KodeKategori1">
                                                    <option value="">Pilih</option>
                                                    @foreach ($categories as $category)
                                                        @if ($category->KodeKategori == $needs1->KodeKategori)
                                                            <option value="{{ $category['KodeKategori'] }}" selected>
                                                                {{ $category['Kategori'] }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $category['KodeKategori'] }}">
                                                                {{ $category['Kategori'] }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeSubKategori">Sub Kategori Produk
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeSubKategori" name="KodeSubKategori">
                                                    <option value="">Pilih</option>
                                                    @foreach ($subcategories as $sbc)
                                                        @php
                                                            $array_sk = strval($sbc['KodeSubKategori']);
                                                        @endphp
                                                        @if (strlen($array_sk) == 4)
                                                            @if ($array_sk[0] == $needs1->KodeKategori)
                                                                @if ($sbc->KodeSubKategori == $needs1->KodeSubKategori)
                                                                    <option value="{{ $sbc['KodeSubKategori'] }}"
                                                                        selected>
                                                                        {{ $sbc['SubKategori'] }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $sbc['KodeSubKategori'] }}">
                                                                        {{ $sbc['SubKategori'] }}
                                                                    </option>
                                                                @endif
                                                            @endif
                                                        @elseif (strlen($array_sk) == 5)
                                                            @if (substr($array_sk, 0, 2) == $needs1->KodeKategori)
                                                                @if ($sbc->KodeSubKategori == $needs1->KodeSubKategori)
                                                                    <option value="{{ $sbc['KodeSubKategori'] }}"
                                                                        selected>
                                                                        {{ $sbc['SubKategori'] }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $sbc['KodeSubKategori'] }}">
                                                                        {{ $sbc['SubKategori'] }}
                                                                    </option>
                                                                @endif
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="KodeFungsi">Fungsi
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <select class="form-control" id="KodeFungsi" name="KodeFungsi">
                                                <option value="">Pilih</option>
                                                @foreach ($employee as $emply)
                                                @if ($emply->KodeFungsi == $needs1->KodeFungsi)
                                                <option value="{{ $emply["KodeFungsi"] }}" selected>
                                                    {{ $emply["Fungsi"] }}
                                                </option>
                                                @else
                                                <option value="{{$emply["KodeFungsi"] }}">{{ $emply["Fungsi"] }}
                                                </option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> --}}
                                        <input type="text" class="form-control" id="KodeFungsi" name="KodeFungsi"
                                            value="{{ Auth::user()->KodeFungsi }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Alasan">Detail Alasan <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">

                                                <textarea class="form-control" id="Alasan" name="Alasan" rows="5">{{ $needs1->Alasan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="CatatanBarang">CatatanBarang <span
                                                    class="text-danger"></span>
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="CatatanBarang" name="CatatanBarang"
                                                    rows="5">{{ $needs1->CatatanBarang }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Dokumen1">Upload Dokumen Proposal
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group col-lg-7 mb-3">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="Dokumen1"
                                                        name="Dokumen1">
                                                    <label class="custom-file-label">
                                                        @if ($needs1->Dokumen)
                                                            {{ $needs1->ID }}-permintaan.pdf
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Edit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
