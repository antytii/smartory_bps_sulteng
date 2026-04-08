{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
<div class="row justify-content-center h-100 align-items-center">
    <div class="surat">
        <table class="table table-bordered">
            <tr>
                <td><img src="{{ asset('images/bps.png') }}" width="80"> </td>
                <td class="textbps pl-2 col">
                    <p>BADAN PUSAT STATISTIK</p>
                    <p>PROVINSI SULAWESI TENGAH</p>
                </td>
            </tr>
        </table>
        <table class="table table-bordered">
            <tr class="judul">
                <td class="text-center pt-2 pb-3">
                    <p>KERANGKA ACUAN KEGIATAN (TERM OF REFERENCE)</p>
                    <p>PERMINTAAN PENGADAAN PERSONAL COMPUTER (PC) BPS PROVINSI SULAWESI TENGAH</p>
                    <p>TAHUN ANGGARAN 2022</p>
                </td>
            </tr>
        </table>
        <table class="table table-bordered">
            <tr>
                <td style="width: 30%">Kementerian Negara/Lembaga</td>
                <td style="width: 5%">:</td>
                <td>Badan Pusat Statistik</td>
            </tr>
            <tr>
                <td>Unit Eselon II</td>
                <td>:</td>
                <td>BPS Provinsi Sulawesi Tengah</td>
            </tr>
            <tr>
                <td>Unit Eselon III</td>
                <td>:</td>
                <td>Fungsi IPDS</td>
            </tr>
            <tr>
                <td>Program</td>
                <td>:</td>
                <td>(054.01.GG) Program Penyediaan Dan Pelayanan Informasi Statistik</td>
            </tr>
            <tr>
                <td>Kegiatan</td>
                <td>:</td>
                <td>(2901) Pengembangan Sistem Informasi Statistik</td>
            </tr>
            <tr>
                <td>Hasil (Outcome)</td>
                <td>:</td>
                <td>(2901.BMA) Data Dan Informasi Publik, (2901.BMA.002) Sistem Informasi/Aplikasi yang Dibuat /Dikembangkan /Dipelihara</td>
            </tr>
            <tr>
                <td>Komponen</td>
                <td>:</td>
                <td>(051) Persiapan</td>
            </tr>
            <tr>
                <td>Grup Akun</td>
                <td>:</td>
                <td>(532111) Belanja Modal Peralatan Dan Mesin</td>
            </tr>
            <tr>
                <td>Item Rincian  dalam POK</td>
                <td>:</td>
                <td>Pengadaan PC</td>
            </tr>
        </table>
    </div>
</div>
@endsection
