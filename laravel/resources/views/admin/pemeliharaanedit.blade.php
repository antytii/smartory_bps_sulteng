{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Edit</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Pemeliharaan</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Pemeliharaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide4" action="/pemeliharaan/{{ $self_main->ID }}" method="post"
                                enctype="multipart/form-data">
                                @method('put')
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeBarang">Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeBarang" name="KodeBarang" disabled>
                                                    <option value="">Pilih</option>
                                                    @foreach ($inventories as $invent)
                                                        @php
                                                            $n = 0;
                                                        @endphp
                                                        @foreach ($maintanances as $main)
                                                            @if ($main->KodeBarang == $invent->KodeBarang)
                                                                @php
                                                                    $n++;
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                        @if ($n == 0)
                                                            <option value="{{ $invent['KodeBarang'] }}">
                                                                {{ $invent['KodeBarang'] }}
                                                                - {{ $invent['NamaBarang'] }}
                                                            </option>
                                                        @else
                                                            @if ($invent->KodeBarang == $self_main->KodeBarang)
                                                                <option value="{{ $invent['KodeBarang'] }}" selected>
                                                                    {{ $invent['KodeBarang'] }} -
                                                                    {{ $invent['NamaBarang'] }}
                                                                </option>
                                                            @endif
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
                                                    id="TanggalMulai"
                                                    value="{{ $self_main->TanggalMulai->format('d-m-Y') }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TanggalSelesai">Tanggal Selesai
                                                Pemeliharaan<span class="text-danger">*</span></label>
                                            <div class="col-lg-7">
                                                <input name="TanggalSelesai" class="datepicker-default form-control"
                                                    id="TanggalSelesai"
                                                    value="@if ($self_main->TanggalSelesai) {{ $self_main->TanggalSelesai->format('d-m-Y') }} @endif">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TempatPemeliharaan">Tempat
                                                Pemeliharaan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="TempatPemeliharaan"
                                                    name="TempatPemeliharaan"
                                                    value="{{ $self_main->TempatPemeliharaan }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Harga">Harga <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Harga1" name="Harga"
                                                    value="{{ $self_main->Harga }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="CatatanPemeliharaan">Catatan
                                                Kerusakan Barang
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="CatatanPemeliharaan" name="CatatanPemeliharaan"
                                                    rows="5">{{ $self_main->CatatanPemeliharaan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nota">Nota (PDF)
                                            </label>
                                            <div class="input-group col-lg-7 mb-3">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="Nota" name="Nota">
                                                    <label class="custom-file-label">
                                                        @if ($self_main->Nota)
                                                            {{ $self_main->ID }}_pemeliharaan_nota.pdf
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Update</button>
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

    <script>
        var rupiah1 = document.getElementById("Harga1");
        rupiah1.addEventListener("keyup", function(e) {
            // tambahkan 'Rp.' pada saat form di ketik
            // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
            rupiah1.value = formatRupiah(this.value);
        });

        /* Fungsi formatRupiah */
        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, "").toString(),
                split = number_string.split(","),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            // tambahkan titik jika yang di input sudah menjadi angka ribuan
            if (ribuan) {
                separator = sisa ? "." : "";
                rupiah += separator + ribuan.join(".");
            }

            rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
            return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";
        }
    </script>
@endsection
