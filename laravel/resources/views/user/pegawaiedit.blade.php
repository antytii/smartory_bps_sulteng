{{-- Extends layout --}}
@extends('user.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Pegawai</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <form class="form-valide-pegawai" onsubmit="return confirmPegawai()" action="/pegawai/{{ $employee->NIP }}"
            method="post" enctype="multipart/form-data">
            @method('put')
            @csrf
            <!-- row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Edit</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <input type="text" class="form-control" id="menu" name="menu" value="edit" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NIP1">NIP
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="NIP" name="NIP"
                                                    value="{{ $employee->NIP }}" disabled>
                                                <input type="text" class="form-control" id="NIP1" name="NIP1"
                                                    value="{{ $employee->NIP }}" hidden>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="OldNIP" name="OldNIP"
                                            value="{{ $employee->NIP }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nama">Nama
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Nama1" name="Nama1"
                                                    value="{{ $employee->Nama }}" disabled>
                                                <input type="text" class="form-control" id="Nama" name="Nama"
                                                    value="{{ $employee->Nama }}" hidden>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="qual">
                                            <label class="col-lg-3 col-form-label" for="KodeWilayah">Wilayah Kantor BPS
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeWilayah1" name="KodeWilayah1"
                                                    disabled>
                                                    <option value="">Pilih</option>
                                                    @foreach ($offices as $off)
                                                        @if ($off->KodeWilayah == $employee->KodeWilayah)
                                                            <option value="{{ $off->KodeWilayah }}" selected>
                                                                {{ $off->NamaKantor }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                    <option value="7200">BPS Provinsi Sulawesi Tengah</option>
                                                </select>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="KodeWilayah" name="KodeWilayah"
                                            value="{{ $employee->KodeWilayah }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeFungsi1">Fungsi
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeFungsi11" name="KodeFungsi11"
                                                    disabled>
                                                    <option value="">Pilih</option>
                                                    @foreach ($fungsi as $fung)
                                                        @if ($fung->KodeFungsi == $employee->KodeFungsi)
                                                            <option value="{{ $fung->KodeFungsi }}" selected>
                                                                {{ $fung->Fungsi }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $fung->KodeFungsi }}">
                                                                {{ $fung->Fungsi }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="KodeFungsi1" name="KodeFungsi1"
                                            value="{{ $employee->KodeFungsi }}" hidden>
                                        <input type="text" class="form-control" id="OldFungsi" name="OldFungsi"
                                            value="{{ $employee->KodeFungsi }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeJabatan">Jabatan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeJabatan1" name="KodeJabatan1"
                                                    disabled>
                                                    <option value="">Pilih</option>
                                                    @foreach ($jabatan as $jab)
                                                        @if ($jab->KodeJabatan == $employee->KodeJabatan)
                                                            <option value="{{ $jab->KodeJabatan }}" selected>
                                                                {{ $jab->NamaJabatan }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $jab->KodeJabatan }}">
                                                                {{ $jab->NamaJabatan }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="KodeJabatan" name="KodeJabatan"
                                            value="{{ $employee->KodeJabatan }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Pangkat">Pangkat
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Pangkat" name="Pangkat"
                                                    value="{{ $employee->Pangkat }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Golongan">Golongan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Golongan" name="Golongan"
                                                    value="{{ $employee->Golongan }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="email">Email <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="email" class="form-control" id="email" name="email"
                                                    value="{{ $employee->email }}" placeholder="name@example.com">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NomorHP">Nomor HP</label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="NomorHP" name="NomorHP"
                                                    value="{{ $employee->NomorHP }}">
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
                                            <label class="col-lg-3 col-form-label" for="Username1">Username
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Username11" name="Username11"
                                                    value="{{ $employee->Username }}" disabled>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="Username1" name="Username1"
                                            value="{{ $employee->Username }}" hidden>
                                        <input type="text" class="form-control" id="UsernameOld" name="UsernameOld"
                                            value="{{ $employee->Username }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="passwordPE">Password
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="password" class="form-control" id="passwordPE"
                                                    name="passwordPE" value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-3"></div>
                                            @if ($employee->Foto)
                                                <img src="{{ asset('storage/' . $employee->Foto) }}"
                                                    class="img-preview img-fluid col-6 col-lg-3">
                                            @else
                                                <img class="img-preview img-fluid col-6 col-lg-3">
                                            @endif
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
                                        {{-- <div class="form-group row">
                                            <label class="col-3 col-sm-3 col-form-label" for="aktif">Aktif
                                            </label>
                                            <div class="col-6 col-lg-8 col-sm-6 ml-5">
                                                @if ($employee->aktif == 1)
                                                    <input type="checkbox" class="form-check-input" value="1" id="aktif"
                                                        name="aktif" checked>
                                                @else
                                                    <input type="checkbox" class="form-check-input" value="1" id="aktif"
                                                        name="aktif">
                                                @endif
                                            </div>
                                        </div> --}}
                                        <input type="text" class="form-control" value="1" id="aktif" name="aktif" hidden>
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
