{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Pengadaan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Tambah</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <form class="form-valide" action="/pengadaan" method="post">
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
                                        <input type="text" class="form-control" id="menu" name="menu"
                                            value="" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Nama">Nama Pengadaan (Judul
                                                Surat)
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Nama" name="Nama"
                                                    placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeWilayah">Unit Eselon II
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeWilayah" name="KodeWilayah">
                                                    <option value="">Pilih</option>
                                                    <option value="7200">BPS  Provinsi Sulawesi Tengah</option>
                                                    {{-- @foreach ($offices as $off)
                                                <option value="{{ $off->KodeWilayah }}">{{ $off->NamaKantor }}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeFungsi">Unit Eselon III
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="KodeFungsi" name="KodeFungsi">
                                                    <option value="">Pilih</option>
                                                    @foreach ($functions as $fun)
                                                        <option value="{{ $fun->KodeFungsi }}">{{ $fun->Fungsi }}
                                                        </option>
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
                                                        <option value="{{ $category['KodeKategori'] }}">
                                                            {{ $category['Kategori'] }}</option>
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
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row" id="barangAtk" hidden>
                                            <label class="col-lg-3 col-form-label" for="NamaBarang1">Nama Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control" id="NamaBarang1" name="NamaBarang1" disabled>
                                                    <option value="">Pilih</option>
                                                </select>
                                                <input name="NewBarang" class="form-control" id="NewBarang"
                                                    placeholder="Masukkan nama barang..." hidden disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="latarBelakang">Latar Belakang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="latarBelakang" name="latarBelakang" rows="5" placeholder=""></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="maksud">Maksud
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="maksud" name="maksud" rows="5" placeholder=""></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="tujuan">Tujuan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <textarea class="form-control" id="tujuan" name="tujuan" rows="5" placeholder=""></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="TanggalPengadaan">Tanggal
                                                Pengadaan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input name="TanggalPengadaan" class="datepicker-default form-control"
                                                    id="TanggalPengadaan" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Jumlah">Jumlah Barang <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Jumlah" name="Jumlah"
                                                    placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Satuan">Satuan(eksp/unit/set)
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Satuan" name="Satuan"
                                                    placeholder="">
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" id="JumlahIn" name="JumlahIn"
                                            value="0" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="HargaSatuan">Harga Satuan
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="HargaSatuan"
                                                    name="HargaSatuan" placeholder="Rp....">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Harga">Harga full
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Harga" name="Harga"
                                                    placeholder="Rp...">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Supplier">Nama Supplier
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="Supplier"
                                                    name="Supplier" placeholder="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="ContSupplier">Kontak Supplier
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="ContSupplier"
                                                    name="ContSupplier"
                                                    placeholder="Masukkan nomor HP/telepon supplier..">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Catatan">Catatan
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
                            <h4 class="card-title">Produk Spesifik</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-validation">
                                <div class="row">
                                    <div class="col-xl-12">
                                        {{-- <input type="text" class="form-control" id="NamaProduk" name="NamaProduk"
                                                value="tes" hidden>
                                    <div id="laptopc" hidden>
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk1">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk1" name="Merk1">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Processor1">Processor</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Processor1" name="Processor1"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="RAM">RAM</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="RAM" name="RAM" value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Hardisk">Hardisk</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Hardisk1" name="Hardisk1"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="GraphicsIntegrated">Graphics
                                                integrated</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="GraphicsIntegrated"
                                                    name="GraphicsIntegrated" value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="UkuranLayar">Ukuran Layar</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="UkuranLayar1" name="UkuranLayar1"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="SSD">SSD</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="SSD" name="SSD"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="OS">OS</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="OS1" name="OS1"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="LAN">LAN</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="LAN1" name="LAN1"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="viewer" hidden>
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk" name="Merk">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="OS">Projection System</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="OS" name="OS"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="UkuranLayar">LCD</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="UkuranLayar" name="UkuranLayar"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="LAN">LAN</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="LAN" name="LAN"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Resolution">Resolution</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Resolution" name="Resolution"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Connectivity">USB Type</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Connectivity" name="Connectivity"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Watt">Daya</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Watt" name="Watt"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="printer" hidden>
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk2" name="Merk2">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Resolution">Print resolution</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Resolution2" name="Resolution2"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PrintSpeed">Print speed</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PrintSpeed" name="PrintSpeed"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PageOut">First Page Out</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PageOut" name="PageOut"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PrintColor">Cartridge Ink</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PrintColor" name="PrintColor"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Connectivity">Connectivity</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Connectivity2" name="Connectivity2"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Processor">Processor</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Processor" name="Processor"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Hardisk">Memory</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Hardisk" name="Hardisk"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Duplex">Two-sided/Duplex Printing</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Duplex" name="Duplex"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Durability">Tingkat Daya Tahan</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Durability" name="Durability"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="furnitur" hidden>
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk3">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk3" name="Merk3">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="BahanBaku">Bahan Baku</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="BahanBaku" name="BahanBaku"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="kendaraan" hidden>
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk4">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk4" name="Merk4">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Jenis">Jenis</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Jenis" name="Jenis"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="BahanBakar">Bahan Bakar</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="BahanBakar" name="BahanBakar"
                                                    value="">
                                            </div>
                                        </div>
                                    </div> --}}

                                        <table class="table table-borderless">
                                            <thead>
                                                <tr>
                                                    <th style="width: 30%">Kategori Spesifikasi</th>
                                                    <th style="width: 60%">Detail Spesifikasi</th>
                                                    <th style="width: 10%"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <input type="text" name="NamaSpek[0]" id="NamaSpek0"
                                                            class="form-control" placeholder="Contoh: Processor">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="Spek[0]" id="Spek0"
                                                            class="form-control"
                                                            placeholder="10th Generation Intel 4 Core i7">
                                                    </td>
                                                    <td><button type="button" name="add" id="add"
                                                            class="btn btn-success"><i style="color: #fff"
                                                                class="fa fa-plus"></i></button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-borderless" style="margin-top: -15px">
                                            <tbody id="spek_tambah">

                                            </tbody>
                                        </table>
                                        <input type="text" name="num" id="num" value="0" hidden>
                                        {{-- <input type="text" name="count" class="form-control" hidden> --}}
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Buat</button>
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

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function () {
        $('#KodeSubKategori1').on('change', function() {
            var KodeSubKategori = $(this).val();
            if (KodeSubKategori) {
                console.log("ada sub kategori");
                alert("hah");
            } else {
                console.log("tidak adaaaa");
                alert("haaah");
            }
        })
    })
</script> --}}
@endsection
