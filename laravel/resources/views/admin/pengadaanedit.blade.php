{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Pengadaan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <form class="form-valide" onsubmit="return confirmJumlah()" action="/pengadaan/{{ $procurement->ID }}"
            method="post">
            @method('put')
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Detail Informasi</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nama">Nama Pengadaan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Nama" name="Nama"
                                                    value="{{ $procurement->Nama }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeWilayah">Unit Eselon II
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" for="KodeWilayah" name="KodeWilayah">
                                                    <option value="">Pilih</option>
                                                    @foreach ($offices as $off)
                                                        @if ($off->KodeWilayah == $procurement->KodeWilayah)
                                                            <option value="{{ $off->KodeWilayah }}" selected>
                                                                {{ $off->NamaKantor }}
                                                            </option>
                                                            {{-- @else
                                                <option value="{{ $off->KodeWilayah }}">{{ $off->NamaKantor }}</option> --}}
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeFungsi">Unit Eselon III
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" for="KodeFungsi" name="KodeFungsi">
                                                    <option value="">Pilih</option>
                                                    @foreach ($functions as $fun)
                                                        @if ($fun->KodeFungsi == $procurement->KodeFungsi)
                                                            <option value="{{ $fun->KodeFungsi }}" selected>
                                                                {{ $fun->Fungsi }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $fun->KodeFungsi }}">{{ $fun->Fungsi }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeKategori1">Kategori Produk
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeKategori1" name="KodeKategori1">
                                                    <option value="">Pilih</option>
                                                    @foreach ($categories as $category)
                                                        @if ($category->KodeKategori == $procurement->KodeKategori)
                                                            <option value="{{ $category['KodeKategori'] }}" selected>
                                                                {{ $category['Kategori'] }}</option>
                                                        @else
                                                            <option value="{{ $category['KodeKategori'] }}">
                                                                {{ $category['Kategori'] }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeSubKategori">SubKategori Produk
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8" id="subkategori">
                                                <select class="form-control" id="KodeSubKategori" name="KodeSubKategori">
                                                    <option value="">Pilih</option>
                                                    @foreach ($subcategories as $subcategory)
                                                        @php
                                                            $array_sk = strval($subcategory['KodeSubKategori']);
                                                        @endphp
                                                        @if (strlen($array_sk) == 4)
                                                            @if ($array_sk[0] == $procurement->KodeKategori)
                                                                @if ($subcategory['KodeSubKategori'] == $procurement->KodeSubKategori)
                                                                    <option value="{{ $subcategory['KodeSubKategori'] }}"
                                                                        selected>
                                                                        {{ $subcategory['SubKategori'] }}</option>
                                                                @else
                                                                    <option
                                                                        value="{{ $subcategory['KodeSubKategori'] }}">
                                                                        {{ $subcategory['SubKategori'] }}</option>
                                                                @endif
                                                            @endif
                                                        @elseif (strlen($array_sk) == 5)
                                                            @if (substr($array_sk, 0, 2) == $procurement->KodeKategori)
                                                                @if ($subcategory['KodeSubKategori'] == $procurement->KodeSubKategori)
                                                                    <option value="{{ $subcategory['KodeSubKategori'] }}"
                                                                        selected>
                                                                        {{ $subcategory['SubKategori'] }}</option>
                                                                @else
                                                                    <option
                                                                        value="{{ $subcategory['KodeSubKategori'] }}">
                                                                        {{ $subcategory['SubKategori'] }}</option>
                                                                @endif
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @if ($procurement->KodeKategori == 6)
                                            <div class="form-group row" id="barangAtk">
                                                <label class="col-lg-3 col-form-label" for="NamaBarang1">Nama Barang
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-lg-8">
                                                    <select class="form-control" id="NamaBarang1" name="NamaBarang1">
                                                        <option value="">Pilih</option>
                                                        @foreach ($inventories as $inv)
                                                            @if ($inv->KodeSubKategori == $procurement->KodeSubKategori)
                                                                @if ($inv->KodeBarang == $procurement->KodeBarang)
                                                                    <option value="{{ $inv->KodeBarang }}" selected>
                                                                        [{{ $inv->KodeBarang }}]
                                                                        {{ $inv->NamaBarang }}</option>
                                                                @else
                                                                    <option value="{{ $inv->KodeBarang }}">
                                                                        [{{ $inv->KodeBarang }}]
                                                                        {{ $inv->NamaBarang }}</option>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                        <option value="new" class="text-primary">+ Buat Baru</option>
                                                    </select>
                                                    <input name="NewBarang" class="form-control" id="NewBarang"
                                                        placeholder="Masukkan nama barang..." hidden disabled>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="latarBelakang">Latar Belakang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="latarBelakang" name="latarBelakang" rows="5"
                                                    placeholder="">{{ $procurement->latarBelakang }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="maksud">Maksud
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="maksud" name="maksud" rows="5"
                                                    placeholder="">{{ $procurement->maksud }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="tujuan">Tujuan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="tujuan" name="tujuan" rows="5"
                                                    placeholder="">{{ $procurement->tujuan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TanggalPengadaan">Tanggal Pengadaan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input name="TanggalPengadaan" class="datepicker-default form-control"
                                                    id="TanggalPengadaan"
                                                    value="{{ $procurement->TanggalPengadaan->format('d-m-Y') }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Jumlah">Jumlah Barang <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Jumlah" name="Jumlah"
                                                    value="{{ $procurement->Jumlah }}">
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="JumlahIn" name="JumlahIn"
                                            value="{{ $procurement->JumlahIn }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Satuan">Satuan(eksp/unit/set) <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Satuan" name="Satuan"
                                                    value="{{ $procurement->Satuan }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="HargaSatuan">Harga Satuan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="HargaSatuan"
                                                    name="HargaSatuan" value="{{ $procurement->HargaSatuan }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Harga">Harga full
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Harga" name="Harga"
                                                    value="{{ $procurement->Harga }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Supplier">Nama Supplier
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Supplier" name="Supplier"
                                                    placeholder="Masukkan nama supplier.."
                                                    value="{{ $procurement->Supplier }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="ContSupplier">Kontak Supplier
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="ContSupplier"
                                                    name="ContSupplier" placeholder="Masukkan nomor HP/telepon supplier.."
                                                    value="{{ $procurement->ContSupplier }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Catatan">Catatan
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="Catatan" name="Catatan" rows="5"
                                                    placeholder="">{{ $procurement->Catatan }}</textarea>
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
                            <h4 class="card-title">Produk Spesifik</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table class="table table-borderless" id="tabelSpek">
                                            <thead>
                                                <tr>
                                                    <th style="width: 30%">Kategori Spesifikasi</th>
                                                    <th style="width: 60%">Detail Spesifikasi</th>
                                                    <th style="width: 10%"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $num = 0;
                                                @endphp
                                                @if (count($specs) != null)
                                                    @foreach ($specs as $spec)
                                                        @if ($loop->iteration == 1)
                                                            <tr>
                                                                <td style="width: 30%"><input type="text" name="NamaSpek[0]"
                                                                        class="form-control"
                                                                        value="{{ $spec->Nama ?? '' }}"></td>
                                                                <td style="width: 60%"><input type="text" name="Spek[0]"
                                                                        class="form-control"
                                                                        value="{{ $spec->Spek ?? '' }}"></td>
                                                                <td style="width: 10%"><button type="button" name="add"
                                                                        id="add" class="btn btn-success"><i
                                                                            style="color: #fff"
                                                                            class="fa fa-plus"></i></button></td>
                                                            </tr>
                                                        @else
                                                            @php
                                                                $num++;
                                                            @endphp
                                                            <tr>
                                                                <td style="width: 30%"><input type="text"
                                                                        name="NamaSpek[{{ $num }}]"
                                                                        class="form-control"
                                                                        value="{{ $spec->Nama ?? '' }}"></td>
                                                                <td style="width: 60%"><input type="text"
                                                                        name="Spek[{{ $num }}]"
                                                                        class="form-control"
                                                                        value="{{ $spec->Spek ?? '' }}"></td>
                                                                <td style="width: 10%"><button type="button" name="remove"
                                                                        id="remove" class="btn btn-danger"><i
                                                                            class="fa fa-times"></i></button>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td style="width: 30%"><input type="text" name="NamaSpek[0]"
                                                                class="form-control" placeholder="Contoh: Processor">
                                                        </td>
                                                        <td style="width: 60%"><input type="text" name="Spek[0]"
                                                                class="form-control"
                                                                placeholder="10th Generation Intel 4 Core i7"></td>
                                                        <td style="width: 10%"><button type="button" name="add" id="add"
                                                                class="btn btn-success"><i style="color: #fff"
                                                                    class="fa fa-plus"></i></button></td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                        <table class="table table-borderless" id="tabelSpekNew" hidden>
                                            <thead>
                                                <tr>
                                                    <th style="width: 30%">Kategori Spesifikasi</th>
                                                    <th style="width: 60%">Detail Spesifikasi</th>
                                                    <th style="width: 10%"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="width: 30%"><input type="text" name="NamaSpek[0]"
                                                            id="NamaSpek0" class="form-control"
                                                            placeholder="Contoh: Processor" disabled>
                                                    </td>
                                                    <td style="width: 60%"><input type="text" name="Spek[0]" id="Spek0"
                                                            class="form-control"
                                                            placeholder="10th Generation Intel 4 Core i7" disabled></td>
                                                    <td style="width: 10%"><button type="button" name="add1" id="add1"
                                                            class="btn btn-success"><i style="color: #fff"
                                                                class="fa fa-plus"></i></button></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-borderless" style="margin-top: -15px">
                                            <tbody id="spek_tambah">

                                            </tbody>
                                        </table>
                                        <input type="text" name="num" id="num" value="{{ $num }}" hidden>

                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection
