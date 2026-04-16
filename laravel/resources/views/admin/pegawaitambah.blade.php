{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Pegawai</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Tambah</a></li>
                </ol>
            </div>
        </div>
        
        {{-- PERBAIKAN: Menghapus class form-valide-pegawai yang memblokir tombol submit --}}
        <form action="/pegawai" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Data diri</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NIP">NIP
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                {{-- PERBAIKAN: Tambah atribut required --}}
                                                <input type="text" class="form-control" id="NIP" name="NIP" value="" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nama">Nama
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Nama" name="Nama" value="" required>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="qual">
                                            <label class="col-lg-3 col-form-label" for="KodeWilayah">Wilayah Kantor BPS
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeWilayah" name="KodeWilayah" required>
                                                    <option value="">Pilih</option>
                                                    <option value="7200">BPS Provinsi Sulawesi Tengah</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeFungsi">Fungsi
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeFungsi" name="KodeFungsi" required>
                                                    <option value="">Pilih</option>
                                                    @foreach ($fungsi as $fung)
                                                        <option value="{{ $fung->KodeFungsi }}">{{ $fung->Fungsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeJabatan">Jabatan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeJabatan" name="KodeJabatan" required>
                                                    <option value="">Pilih</option>
                                                    @foreach ($jabatan as $jab)
                                                        <option value="{{ $jab->KodeJabatan }}">{{ $jab->NamaJabatan }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="JabatanFungsional">Jabatan Fungsional</label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="JabatanFungsional" name="JabatanFungsional"
                                                    value="" placeholder="Contoh: Ahli Pertama / Statistisi Muda">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Pangkat">Pangkat
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Pangkat" name="Pangkat"
                                                    value="" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Golongan">Golongan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Golongan" name="Golongan"
                                                    value="" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="email">Email <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="email" class="form-control" id="email" name="email" value=""
                                                    placeholder="name@example.com" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NomorHP">Nomor HP</label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="NomorHP" name="NomorHP"
                                                    value="">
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
                            <h4 class="card-title">Akun</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Username">Username
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Username" name="Username"
                                                    value="" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="password">Password
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="password" class="form-control" id="password" name="password"
                                                    value="123456" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-3"></div>
                                            <img class="img-preview img-fluid col-6 col-lg-3">
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Foto">Foto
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
                                            <label class="col-3 col-sm-3 col-form-label" for="aktif">Aktif
                                            </label>
                                            <div class="col-6 col-lg-8 col-sm-6 ml-5">
                                                <input type="checkbox" class="form-check-input" value="1" id="aktif"
                                                    name="aktif" checked>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Tambah</button>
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