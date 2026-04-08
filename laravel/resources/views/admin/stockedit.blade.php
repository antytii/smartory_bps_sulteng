{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inventory</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Stock</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <form class="form-valide-stock" onsubmit="return confirmStock()" action="/inventory-stock-update" method="post">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Alokasi Stock {{ $invent->NamaBarang }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="alokasi">Alokasi
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="alokasi" name="alokasi">
                                                    <option value="fungsi" selected>Fungsi</option>
                                                    <option value="hilang">Hilang/rusak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="fieldFungsi">
                                            <label class="col-lg-3 col-form-label" for="FungsiSt">Fungsi
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="FungsiSt" name="FungsiSt">
                                                    <option value="">Pilih</option>
                                                    @foreach ($fungsi as $fu)
                                                        <option value="{{ $fu->KodeFungsi }}">{{ $fu->Fungsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="fieldPenerima">
                                            <label class="col-lg-3 col-form-label" for="Penerima">Penerima
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="Penerima" name="Penerima">
                                                    <option value="">Pilih</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label class="col-lg-3 col-form-label" for="JumlahSt">Jumlah stock barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-2 col-sm-4">
                                                <input type="text" class="form-control" id="JumlahSt" name="JumlahSt"
                                                    placeholder="">
                                            </div>
                                            <div class="col">
                                                <span class="fs-14">{{ $invent->Satuan }}</span>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="Stock" name="Stock"
                                            value="{{ $invent->Stock }}" hidden>
                                        <input type="text" class="form-control" id="KodeBarang" name="KodeBarang"
                                            value="{{ $invent->KodeBarang }}" hidden>
                                        <div class="form-group row">
                                            <div class="col ml-auto">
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
