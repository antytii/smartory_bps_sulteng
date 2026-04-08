{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Inventory</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <form class="form-valide1" action="/inventory/{{ $invent->KodeBarang }}" method="post"
            enctype="multipart/form-data">
            @method('put')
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
                                        {{-- <input type="text" class="form-control" id="menu" name="menu" value="edit" hidden> --}}
                                        <input type="text" class="form-control" id="IdPengadaan" name="IdPengadaan"
                                            value="{{ $invent->IdPengadaan }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NamaBarang">Nama Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="NamaBarang" name="NamaBarang"
                                                    value="{{ $invent->NamaBarang }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk/Type <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk" name="Merk"
                                                    value="{{ $invent->Merk }}">
                                            </div>
                                        </div>
                                        @if ($invent->KodeKategori != 6)
                                            <div class="form-group row">
                                                <label class="col-lg-3 col-form-label" for="SerialNumber">Serial Number /
                                                    Nomor
                                                    Registrasi
                                                </label>
                                                <div class="col-lg-7">
                                                    <input type="text" class="form-control" id="SerialNumber"
                                                        name="SerialNumber" value="{{ $invent->SerialNumber }}">
                                                </div>
                                            </div>
                                        @endif

                                        {{-- INI TAMBAHAN INPUT NO BMN UNTUK HALAMAN EDIT --}}
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="NoBMN">No. BMN</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="NoBMN" name="NoBMN" 
                                                    value="{{ $invent->NoBMN }}" placeholder="Masukkan Nomor BMN barang..">
                                            </div>
                                        </div>

                                        <input type="text" class="form-control" id="KodeKategori" name="KodeKategori"
                                            value="{{ $invent->KodeKategori }}" hidden>
                                        
                                        <input type="text" class="form-control" id="KodeSubKategori"
                                            name="KodeSubKategori" value="{{ $invent->KodeSubKategori }}" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="StatusAktif">Masih Berfungsi
                                            </label>
                                            <div class="col-lg-7 ml-5">
                                                @if ($invent->StatusAktif == 1)
                                                    <input type="checkbox" class="form-check-input" value="1"
                                                        id="StatusAktif" name="StatusAktif" checked> Ya
                                                @else
                                                    <input type="checkbox" class="form-check-input" value="1"
                                                        id="StatusAktif" name="StatusAktif"> Ya
                                                @endif
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="StatusAktif1" name="StatusAktif1"
                                            value="{{ $invent->StatusAktif }}" hidden>
                                        <div class="form-group row" id="tglrusak">
                                            <label class="col-lg-3 col-form-label" for="TanggalRusak">Tanggal Rusak
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                @if ($invent->TanggalRusak)
                                                    <input name="TanggalRusak" class="datepicker-default form-control"
                                                        id="TanggalRusak"
                                                        value="{{ $invent->TanggalRusak->format('d-m-Y') }}">
                                                @else
                                                    <input name="TanggalRusak" class="datepicker-default form-control"
                                                        id="TanggalRusak" value="">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="form-group row" id="qual">
                                            <label class="col-lg-3 col-form-label" for="Kualitas">Kualitas
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="Kualitas" name="Kualitas">
                                                    <option value="">Pilih</option>
                                                    @if ($invent->Kualitas == 'Sangat baik')
                                                        <option value="Sangat baik" selected>Sangat baik</option>
                                                        <option value="Baik">Baik</option>
                                                        <option value="Kurang baik">Kurang baik</option>
                                                    @elseif ($invent->Kualitas == 'Baik')
                                                        <option value="Sangat baik">Sangat baik</option>
                                                        <option value="Baik" selected>Baik</option>
                                                        <option value="Kurang baik">Kurang baik</option>
                                                    @elseif ($invent->Kualitas == 'Kurang baik')
                                                        <option value="Sangat baik">Sangat baik</option>
                                                        <option value="Baik">Baik</option>
                                                        <option value="Kurang baik" selected>Kurang baik</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeRuangan">Lokasi Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeRuangan" name="KodeRuangan">
                                                    <option value="">Pilih</option>
                                                    @foreach ($rooms as $room)
                                                        @if ($room->KodeRuangan == $invent->KodeRuangan)
                                                            <option value="{{ $room['KodeRuangan'] }}" selected>
                                                                {{ $room['Ruangan'] }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $room['KodeRuangan'] }}">
                                                                {{ $room['Ruangan'] }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PemilikSekarang">Pemilik Sekarang
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="PemilikSekarang" name="PemilikSekarang">
                                                    <option value="">Tidak Ada</option>
                                                    @foreach ($employees as $employee)
                                                        @if ($employee->KodeFungsi == $invent->room->KodeFungsi)
                                                            @if ($employee->NIP == $invent->PemilikSekarang)
                                                                <option value="{{ $employee['NIP'] }}" selected>
                                                                    {{ $employee['Nama'] }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $employee['NIP'] }}">
                                                                    {{ $employee['Nama'] }}
                                                                </option>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Bergerak">Bergerak
                                            </label>
                                            <div class="col-lg-7 ml-5">
                                                @if ($invent->Bergerak == 1)
                                                    <input type="checkbox" class="form-check-input" id="Bergerak"
                                                        name="Bergerak" value="1" checked> Ya
                                                @else
                                                    <input type="checkbox" class="form-check-input" id="Bergerak"
                                                        name="Bergerak" value="1"> Ya
                                                @endif
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-3"></div>
                                            @if ($invent->Foto)
                                                <img src="{{ asset('storage/' . $invent->Foto) }}"
                                                    class="img-preview img-fluid col-lg-3">
                                            @else
                                                <img class="img-preview img-fluid col-lg-3">
                                            @endif
                                            <input type="hidden" name="oldFoto" id="oldFoto" value="{{ $invent->Foto }}">
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Foto">Gambar Barang
                                            </label>
                                            <div class="input-group col-lg-7 mb-3">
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
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Warna" name="Warna"
                                                    value="{{ $invent->Warna }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Catatan">Catatan <span>
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="Catatan" name="Catatan" rows="5">{{ $invent->Catatan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto">
                                                <button type="submit" class="btn btn-primary">Upadate</button>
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

    <script>
        // function previewImage() {
        //     const image = document.querySelector('#Foto')
        //     const imgPreview = document.querySelector('.img-preview')

        //     imgPreview.style.display = 'block';

        //     const oFReader = new FileReader();
        //     oFReader.readAsDataURL(image.files[0]);

        //     oFReader.onload = function (oFREvent) {
        //         imgPreview.src = oFREvent.target.result;
        //     }
        // }
    </script>
@endsection