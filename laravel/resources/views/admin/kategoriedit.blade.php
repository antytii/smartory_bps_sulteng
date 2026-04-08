{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Edit</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Kategori</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Kategori</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide-kategori" action="/kategori/{{ $category->KodeKategori }}"
                                method="post">
                                @method('put')
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Kategori">Nama Kategori <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Kategori" name="Kategori"
                                                    value="{{ $category->Kategori }}">
                                            </div>
                                        </div>
                                        <div class="row">
                                            {{-- <div class="col-lg-></div> --}}
                                            <table class="table table-borderless">
                                                <thead>
                                                    {{-- <tr>
                                                    <th style="font-weight: normal">Sub Kategori</th>
                                                    <th style="width: 10%"></th>
                                                </tr> --}}
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $num = 0;
                                                        $pertama = 1;
                                                    @endphp
                                                    @foreach ($subcategory as $sc)
                                                        @php
                                                            $KodeKat = strval($sc->KodeSubKategori);
                                                        @endphp
                                                        @if (strlen($KodeKat) == 4)
                                                            @if ($KodeKat[0] == $category->KodeKategori)
                                                                @if ($pertama == 1)
                                                                    <tr class="row">
                                                                        <td class="col-3">
                                                                            <label class="col-form-label" for="Kategori">Sub
                                                                                Kategori <span
                                                                                    class="text-danger">*</span></label>
                                                                        </td>
                                                                        <td class="col-7 pl-lg-4">
                                                                            <input type="text" name="SubKategori[0]"
                                                                                class="form-control"
                                                                                value="{{ $sc->SubKategori }}" required>
                                                                            <input type="text" name="KodeSubKategori[0]"
                                                                                class="form-control"
                                                                                value="{{ $sc->KodeSubKategori }}" hidden>
                                                                        </td>
                                                                        <td class="col-1"><button type="button" name="add3" id="add3"
                                                                                class="btn btn-success"><i
                                                                                    style="color: #fff"
                                                                                    class="fa fa-plus"></i></button>
                                                                        </td>
                                                                    </tr>
                                                                    @php
                                                                        $pertama++;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $num++;
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="col-lg-3">
                                                                            <label class="col-form-label"
                                                                                for="Kategori"></label>
                                                                        </td>
                                                                        <td class="col-lg-6">
                                                                            <input type="text"
                                                                                name="SubKategori[{{ $num }}]"
                                                                                class="form-control"
                                                                                value="{{ $sc->SubKategori }}" required>
                                                                            <input type="text"
                                                                                name="KodeSubKategori[{{ $num }}]"
                                                                                class="form-control"
                                                                                value="{{ $sc->KodeSubKategori }}" hidden>
                                                                        </td>
                                                                        <td></td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        @elseif (strlen($KodeKat) == 5)
                                                            @if (substr($KodeKat, 0, 2) == $category->KodeKategori)
                                                                @if ($pertama == 1)
                                                                    <tr>
                                                                        <td class="col-lg-3">
                                                                            <label class="col-form-label" for="Kategori">Sub
                                                                                Kategori <span
                                                                                    class="text-danger">*</span></label>
                                                                        </td>
                                                                        <td class="col-lg-6">
                                                                            <input type="text" name="SubKategori[0]"
                                                                                class="form-control"
                                                                                value="{{ $sc->SubKategori }}" required>
                                                                            <input type="text" name="KodeSubKategori[0]"
                                                                                class="form-control"
                                                                                value="{{ $sc->KodeSubKategori }}" hidden>
                                                                        </td>
                                                                        <td><button type="button" name="add3" id="add3"
                                                                                class="btn btn-success"><i
                                                                                    style="color: #fff"
                                                                                    class="fa fa-plus"></i></button>
                                                                        </td>
                                                                    </tr>
                                                                    @php
                                                                        $pertama++;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $num++;
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="col-lg-3">
                                                                            <label class="col-form-label"
                                                                                for="Kategori"></label>
                                                                        </td>
                                                                        <td class="col-lg-6">
                                                                            <input type="text"
                                                                                name="SubKategori[{{ $num }}]"
                                                                                class="form-control"
                                                                                value="{{ $sc->SubKategori }}" required>
                                                                            <input type="text"
                                                                                name="KodeSubKategori[{{ $num }}]"
                                                                                class="form-control"
                                                                                value="{{ $sc->KodeSubKategori }}"
                                                                                hidden>
                                                                        </td>
                                                                        <td></td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <input type="text" name="num1" id="num3" value="0" hidden>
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
