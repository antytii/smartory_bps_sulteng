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
    <form class="form-valide" action="/admin/pengadaan/" method="post">
        @csrf
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Buat Pengadaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <div class="row">
                                <div class="col-xl-12">
                                    <input type="text" class="form-control" id="menu" name="menu"
                                        value="edittambah" hidden>
                                    <input type="text" class="form-control" id="IdPengadaanOld" name="IdPengadaanOld"
                                        value="{{ $procurement->ID }}" hidden>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="Nama">Nama Pengadaan
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="Nama" name="Nama"
                                                value="{{ $procurement->Nama }} (New)">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="Supplier">Nama Supplier
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="Supplier" name="Supplier"
                                                placeholder="Masukkan nama supplier.." value="{{ $procurement->Supplier }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="ContSupplier">Kontak Supplier
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="ContSupplier" name="ContSupplier"
                                                placeholder="Masukkan nomor HP/telepon supplier.." value="{{ $procurement->ContSupplier }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="TanggalPengadaan">Tanggal Pengadaan
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input name="TanggalPengadaan" class="datepicker-default form-control"
                                                id="TanggalPengadaan" value="{{ $procurement->TanggalPengadaan }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="KodeKate">Kategori Produk
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <select class="form-control" id="KodeKate" name="KodeKate" disabled>
                                                <option value="">Pilih</option>
                                                @foreach ($categories as $category)
                                                @if ($category->KodeKategori == $procurement->KodeKategori)
                                                <option value="{{ $category["KodeKategori"] }}" selected>
                                                    {{ $category["Kategori"] }}</option>
                                                @else
                                                <option value="{{ $category["KodeKategori"] }}">
                                                    {{ $category["Kategori"] }}</option>
                                                @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" id="KodeKategori1" name="KodeKategori1"
                                        value="{{ $procurement->KodeKategori }}" hidden>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="KodeSubKate">SubKategori Produk
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7" id="subkategori">
                                            <select class="form-control" id="KodeSubKate" name="KodeSubKate" disabled>
                                                <option value="">Pilih</option>
                                                @for ($n = 1; $n <= $count_category; $n++)
                                                @if ($procurement->category->KodeKategori == $n)
                                                    @foreach ($subcategories as $subcategory)
                                                    @php
                                                        $array_sk = strval($subcategory['KodeSubKategori']);
                                                    @endphp
                                                    @if ($array_sk[0] == $n)
                                                    @if ($subcategory["KodeSubKategori"] == $procurement->KodeSubKategori)
                                                    <option value="{{ $subcategory["KodeSubKategori"] }}" selected>
                                                        {{ $subcategory['SubKategori'] }}</option>
                                                    @else
                                                    <option value="{{ $subcategory["KodeSubKategori"] }}">
                                                        {{ $subcategory['SubKategori'] }}</option>
                                                    @endif
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                    @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" id="KodeSubKategori" name="KodeSubKategori"
                                        value="{{ $procurement->KodeSubKategori }}" hidden>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="Jumlah">Jumlah Stok <span
                                                class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="Jumlah" name="Jumlah"
                                                value="1">
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" id="JumlahIn" name="JumlahIn"
                                        value="0" hidden>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="HargaSatuan">Harga Satuan
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="HargaSatuan" name="HargaSatuan"
                                                value="{{ $procurement->HargaSatuan }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label" for="Harga">Harga full
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-7">
                                            <input type="text" class="form-control" id="Harga" name="Harga"
                                                value="{{ $procurement->HargaSatuan }}">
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
                                    <input type="text" class="form-control" id="NamaProduk" name="NamaProduk"
                                                value="tes" hidden>
                                    @if ($procurement->KodeSubKategori == "1001" || $procurement->KodeSubKategori == "1004")
                                    <div id="laptopc">
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk1">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk1" name="Merk1" value="{{ $procurement->specDevice->Merk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Processor1">Processor</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Processor1" name="Processor1"
                                                    value="{{ $procurement->specDevice->Processor }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="RAM">RAM</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="RAM" name="RAM" value="{{ $procurement->specDevice->RAM }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Hardisk">Hardisk</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Hardisk1" name="Hardisk1"
                                                    value="{{ $procurement->specDevice->Hardisk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="SSD">SSD</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="SSD" name="SSD"
                                                    value="{{ $procurement->specDevice->SSD }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="GraphicsIntegrated">Graphics
                                                integrated</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="GraphicsIntegrated"
                                                    name="GraphicsIntegrated" value="{{ $procurement->specDevice->GraphicsIntegrated }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="UkuranLayar">Ukuran Layar</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="UkuranLayar1" name="UkuranLayar1"
                                                    value="{{ $procurement->specDevice->UkuranLayar }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="OS">OS</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="OS1" name="OS1"
                                                    value="{{ $procurement->specDevice->OS }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="LAN">LAN</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="LAN1" name="LAN1"
                                                    value="{{ $procurement->specDevice->LAN }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($procurement->KodeSubKategori == "1002")
                                    <div id="viewer">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk" name="Merk" value="{{ $procurement->specDevice->Merk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="OS">Projection System</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="OS" name="OS"
                                                    value="{{ $procurement->specDevice->OS }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="UkuranLayar">LCD</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="UkuranLayar" name="UkuranLayar"
                                                    value="{{ $procurement->specDevice->UkuranLayar }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="LAN">LAN</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="LAN" name="LAN"
                                                    value="{{ $procurement->specDevice->LAN }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Resolution">Resolution</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Resolution" name="Resolution"
                                                    value="{{ $procurement->specDevice->Resolution }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Connectivity">USB Type</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Connectivity" name="Connectivity"
                                                    value="{{ $procurement->specDevice->Connectivity }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Watt">Daya</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Watt" name="Watt"
                                                    value="{{ $procurement->specDevice->Watt }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($procurement->KodeSubKategori == "1003")
                                    <div id="printer">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Merk">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk2" name="Merk2" value="{{ $procurement->specDevice->Merk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Resolution">Print resolution</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Resolution2" name="Resolution2"
                                                    value="{{ $procurement->specDevice->Resolution }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PrintSpeed">Print speed</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PrintSpeed" name="PrintSpeed"
                                                    value="{{ $procurement->specDevice->PrintSpeed }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PageOut">First Page Out</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PageOut" name="PageOut"
                                                    value="{{ $procurement->specDevice->PageOut }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="PrintColor">Cartridge Ink</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="PrintColor" name="PrintColor"
                                                    value="{{ $procurement->specDevice->PrintColor }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Connectivity">Connectivity</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Connectivity2" name="Connectivity2"
                                                    value="{{ $procurement->specDevice->Connectivity }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Processor">Processor</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Processor" name="Processor"
                                                    value="{{ $procurement->specDevice->Processor }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Hardisk">Memory</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Hardisk" name="Hardisk"
                                                    value="{{ $procurement->specDevice->Hardisk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Duplex">Two-sided/Duplex Printing</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Duplex" name="Duplex"
                                                    value="{{ $procurement->specDevice->Duplex }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Durability">Tingkat Daya Tahan</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Durability" name="Durability"
                                                    value="{{ $procurement->specDevice->Durability }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($procurement->KodeKategori == "2")
                                    <div id="furnitur">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Merk3">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk3" name="Merk3" value="{{ $procurement->specFurniture->Merk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="BahanBaku">Bahan Baku</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="BahanBaku" name="BahanBaku"
                                                    value="{{ $procurement->specFurniture->BahanBaku }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($procurement->KodeKategori == "3")
                                    <div id="kendaraan">
                                        <div class="form-group row" id="adalagi">
                                            <label class="col-lg-3 col-form-label" for="Merk4">Merk
                                            </label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Merk4" name="Merk4" value="{{ $procurement->specVehicle->Merk }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Jenis">Jenis</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="Jenis" name="Jenis"
                                                    value="{{ $procurement->specVehicle->Jenis }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="BahanBakar">Bahan Bakar</label>
                                            <div class="col-lg-7">
                                                <input type="text" class="form-control" id="BahanBakar" name="BahanBakar"
                                                    value="{{ $procurement->specVehicle->BahanBakar }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="form-group row">
                                        <div class="col ml-auto text-right">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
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
