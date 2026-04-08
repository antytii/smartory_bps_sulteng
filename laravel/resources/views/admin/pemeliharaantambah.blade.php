{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Tambah</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Pemeliharaan</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Buat Pemeliharaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide3" action="/pemeliharaan" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeBarang">Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeBarang" name="KodeBarang">
                                                    <option value="">Pilih</option>
                                                    @foreach ($inventories as $invent)
                                                        @php
                                                            $n = 0;
                                                        @endphp
                                                        @foreach ($maintanances as $main)
                                                            @if ($main->KodeBarang == $invent->KodeBarang)
                                                                @if (!$main->TanggalSelesai)
                                                                    @php
                                                                        $n++;
                                                                    @endphp
                                                                @else
                                                                    @if (strtotime($main->TanggalSelesai) > time())
                                                                        @php
                                                                            $n++;
                                                                        @endphp
                                                                    @endif
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                        @if ($n == 0)
                                                            <option value="{{ $invent['KodeBarang'] }}">
                                                                {{ $invent['KodeBarang'] }} -
                                                                {{ $invent['NamaBarang'] }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TanggalMulai">Tanggal Mulai
                                                Pemliharaan <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input name="TanggalMulai" class="datepicker-default form-control"
                                                    id="TanggalMulai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TanggalSelesai">Tanggal Selesai
                                                Pemeliharaan</label>
                                            <div class="col-lg-7">
                                                <input name="TanggalSelesai" class="datepicker-default form-control"
                                                    id="TanggalSelesai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TempatPemeliharaan">Tempat
                                                Pemeliharaan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="TempatPemeliharaan"
                                                    name="TempatPemeliharaan" value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Harga">Harga
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Harga" name="Harga" value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="CatatanPemeliharaan">Catatan
                                                Kerusakan Barang
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="CatatanPemeliharaan" name="CatatanPemeliharaan" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nota">Nota (PDF)
                                            </label>
                                            <div class="input-group col-lg-7 mb-3">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="Nota" name="Nota">
                                                    <label class="custom-file-label">Pilih file</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Buat</button>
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
