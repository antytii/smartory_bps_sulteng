{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Permintaan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Tambah</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tambah Permintaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide6" action="/kebutuhan" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeKategori1">Kategori Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeKategori1" name="KodeKategori1">
                                                    <option value="">Pilih</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['KodeKategori'] }}">
                                                            {{ $category['Kategori'] }}</option>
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
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Fungsi">Fungsi
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeFungsi" name="KodeFungsi">
                                                    <option value="">Pilih</option>
                                                    @foreach ($employee as $emply)
                                                        <option value="{{ $emply['KodeFungsi'] }}">
                                                            {{ $emply['Fungsi'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="CatatanBarang">Catatan/Spesifikasi
                                                Barang
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="CatatanBarang" name="CatatanBarang" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Alasan">Alasan Permintaan <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="Alasan" name="Alasan" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Dokumen">Upload Dokumen Proposal
                                                {{-- <span class="text-danger">*</span> --}}
                                            </label>
                                            <div class="input-group col-lg-7 mb-3">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="Dokumen"
                                                        name="Dokumen">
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
