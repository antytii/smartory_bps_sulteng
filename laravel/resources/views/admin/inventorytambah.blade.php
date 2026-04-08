{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inventory</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Tambah</a></li>
                </ol>
            </div>
        </div>
        <form class="form-valide1" onsubmit="return confirm('{!! url('/pengadaan-tambah') !!}')" action="/inventory" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="row form-smart">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">General</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <input type="text" class="form-control" id="IdPengadaan" name="IdPengadaan"
                                            value="{{ $product['ID'] }}" hidden>
                                        <input type="text" class="form-control" id="JumlahIn" name="JumlahIn" value="0"
                                            hidden>
                                        <div class="form-group row">
                                            <p class="col-lg-12 col-form-label fs-12">{{ $product->Nama }}
                                            </p>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NamaBarang">Nama Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="NamaBarang" name="NamaBarang"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk/Type <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Merk" name="Merk">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="SerialNumber">Serial Number / Nomor
                                                Registrasi
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="SerialNumber"
                                                    name="SerialNumber">
                                            </div>
                                        </div>
                                        
                                        {{-- INI TAMBAHAN INPUT NO BMN --}}
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NoBMN">No. BMN</label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="NoBMN" name="NoBMN" 
                                                    placeholder="Masukkan Nomor BMN barang..">
                                            </div>
                                        </div>

                                        <input type="text" class="form-control" id="KodeKategori" name="KodeKategori"
                                            value="{{ $product->KodeKategori }}" hidden>
                                        <input type="text" class="form-control" id="KodeSubKategori"
                                            name="KodeSubKategori" value="{{ $product->KodeSubKategori }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="StatusAktif">Masih Berfungsi
                                            </label>
                                            <div class="col-lg-8 ml-5">
                                                <input type="checkbox" class="form-check-input" value="1" id="StatusAktif"
                                                    name="StatusAktif" checked> Ya
                                            </div>
                                        </div>
                                        <div class="form-group row" id="tglrusak" hidden>
                                            <label class="col-lg-3 col-form-label" for="TanggalRusak">Tanggal Rusak <span
                                                    class="text-danger">*</span><span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input name="TanggalRusak" class="datepicker-default form-control"
                                                    id="TanggalRusak" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="qual">
                                            <label class="col-lg-3 col-form-label" for="Kualitas">Kualitas
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="Kualitas" name="Kualitas">
                                                    <option value="">Pilih</option>
                                                    <option value="Sangat baik">Sangat baik</option>
                                                    <option value="Baik">Baik</option>
                                                    <option value="Kurang baik">Kurang baik</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeRuangan">Lokasi Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeRuangan" name="KodeRuangan">
                                                    <option value="">Pilih</option>
                                                    @foreach ($rooms as $room)
                                                        <option value="{{ $room->KodeRuangan }}">{{ $room['Ruangan'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PemilikSekarang">Pemilik Sekarang
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="PemilikSekarang" name="PemilikSekarang">
                                                    <option value="">Pilih</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Bergerak">Bergerak
                                            </label>
                                            <div class="col-lg-8 ml-5">
                                                <input type="checkbox" class="form-check-input" id="Bergerak"
                                                    name="Bergerak" value="1"> Ya
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-3"></div>
                                            <img class="img-preview img-fluid col-lg-3">
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Foto">Gambar Barang
                                            </label>
                                            <div class="input-group col-lg-8 mb-3">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="Foto" name="Foto"
                                                        onchange="previewImage()">
                                                    <label class="custom-file-label">Pilih file</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Warna">Warna
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Warna" name="Warna"
                                                    placeholder="Masukkan warna dominan barang..">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Catatan">Catatan <span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="Catatan" name="Catatan" rows="5" placeholder=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cek Spesifikasi</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table class="table table-borderless">
                                            <thead>
                                                <tr>
                                                    <th style="width: 30%">Kategori Spesifikasi</th>
                                                    <th style="width: 55%">Detail Spesifikasi</th>
                                                    <th style="width: 15%">Check</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $num = 0;
                                                @endphp
                                                @if ($specs)
                                                    @foreach ($specs as $spec)
                                                        @php
                                                            $num++;
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $spec->Nama }}</td>
                                                            <td>{{ $spec->Spek }}</td>
                                                            <td>
                                                                <div class="text-center"><input type="checkbox"
                                                                        class="form-check-input"
                                                                        id="spek{{ $num }}"
                                                                        name="spek{{ $num }}" value="1">
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                        <input type="text" name="num4" id="num4" value="{{ $num }}" hidden>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($product->KodeKategori == '1' || $product->KodeKategori == '2' || $product->KodeKategori == '3')
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Cek Kelengkapan</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <table class="table table-borderless">
                                                <thead>
                                                    <th style="width: 85%">Komponen</th>
                                                    <th style="width: 15%">Check</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Buku Panduan</td>
                                                        <td>
                                                            <div class="text-center">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="panduan" name="panduan" value="1">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Buku Garansi</td>
                                                        <td>
                                                            <div class="text-center">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="garansi" name="garansi" value="1">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Kabel adaptor/power</td>
                                                        <td>
                                                            <div class="text-center">
                                                                <input type="checkbox" class="form-check-input" id="kabel"
                                                                    name="kabel" value="1">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Cek Performance</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <table class="table table-borderless">
                                                <thead>
                                                    <th style="width: 85%">Performance</th>
                                                    <th style="width: 15%">Check</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Berfungsi dengan baik</td>
                                                        <td>
                                                            <div class="text-center">
                                                                <input type="checkbox" class="form-check-input" id="nyala"
                                                                    name="nyala" value="1">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-lg-12">
                    <div class="form-group row">
                        <div class="col ml-auto text-left mb-4">
                            <button type="submit" class="btn btn-primary" id="submit">Checked!</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection