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
    <div class="row justify-content-center h-100 align-items-center">
        <div class="surat">
            <table class="logo">
                <tr>
                    <td style="width: 20px"><img
                            src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('/images/bps.png'))) }}"
                            style="height: 1.81cm;"> </td>
                    <td class="textbps pl-2 col">
                        <p style="margin-top: -5px">BADAN PUSAT STATISTIK</p>
                        <p style="margin-top: 5px">PROVINSI SULAWESI TENGAH</p>
                    </td>
                </tr>
            </table>
            <table class="judul">
                <tr>
                    <td>
                        <p style="margin-top: 0px;">KERANGKA ACUAN KEGIATAN (TERM OF REFERENCE)</p>
                        <p>PERMINTAAN PENGADAAN PERSONAL COMPUTER (PC) BPS PROVINSI SULAWESI TENGAH</p>
                        <p>TAHUN ANGGARAN 2022</p>
                    </td>
                </tr>
            </table>
            <table class="info">
                <tr>
                    <td style="width: 35%">Kementerian Negara/Lembaga</td>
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
                    <td>(2901.BMA) Data Dan Informasi Publik, (2901.BMA.002) Sistem Informasi/Aplikasi yang Dibuat
                        /Dikembangkan /Dipelihara</td>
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
                    <td>Item Rincian dalam POK</td>
                    <td>:</td>
                    <td>Pengadaan PC</td>
                </tr>
            </table>
            <table>
                <tr class="subjudul">
                    <td style="width: 5%">I.</td>
                    <td>Pendahuluan</td>
                </tr>
                <tr>
                    <td>1.1.</td>
                    <td>Latar Belakang</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="text-indent: 0.75cm;">Disruption Era mengharuskan setiap elemen dalam suatu sistem untuk
                        melakukan
                        transformasi. Transformasi diperlukan untuk meningkat efektifitas dan efisiensi dalam melakukan
                        suatu
                        proses dan peningkatan kinerja. Transformasi teknologi menjadi leading innovation dalam
                        menghadapi
                        disruption era, dimana setiap kegiatan dapat dilakukan secara fleksible baik secara tempat
                        maupun
                        waktu
                        dengan hasil yang optimal. Untuk mendukung transformasi teknologi dalam mendukung kegiatan
                        perkantoran,
                        diperlukan sistem terintegrasi dan aplikasi penunjang. Selain itu dukungan sarana dan prasarana
                        sangat
                        penting dalam mewujudkan efektifitas dan efisiensi kinerja. Dengan cepat nya perubahan teknologi
                        dibutuhkan penyesuian sarana dan prasarana, salah satu nya perangkat yang dibutuhkan adalah
                        Personal
                        Computer (PC) dengan spesifikasi mumpuni yang dapat digunakan untuk pengembangan aplikasi,
                        designing
                        dan
                        rendering video, design graphis serta multimedia high tech. Dengan era multimedia dan sosial
                        media
                        publisitas dan penyebaran informasi tidak terlepas pemanfaatan video dan infografis, Badan Pusat
                        Statistik perlu melakukan tranformasi mewujudkan lembaga penyedia data yang informatif, sehingga
                        penyampaian data dan informasi lebih mudah tersampaikan ke masyarakat dan konsumen data. Peran
                        PC
                        dengan
                        speksifikasi mumpuni dalam kegiatan perkantoran sangat penting terutama untuk peningkatan
                        kinerja
                        pegawai, rancangan publisitas, pengelolaan dan pengolahan data dan informasi. Untuk itu
                        dibutuhkan
                        perangkat yang mutakhir dengan spesifikasi yang dapat menyesuaikan kebutuhan terkini untuk
                        mendukung
                        kegiatan perkantoran.</td>
                </tr>
                <tr class="subsubjudul">
                    <td>1.2.</td>
                    <td>Maksud dan Tujuan</td>
                </tr>
                <tr class="subtitle">
                    <td></td>
                    <td>Maksud</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Maksud dari kegiatan pengadaan ini secara umum adalah untuk memudahkan kerja pegawai dalam
                        proses
                        pengelolaan data dan informasi, publisitas, perancagan video dan infografis sehingga dapat
                        meningkatkan
                        kinerja pegawai di lingkungan badan pusat statistik provinsi Sulawesi Tengah.</td>
                </tr>
                <tr class="subtitle">
                    <td></td>
                    <td>Tujuan</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Tujuan kegiatan pengadaan scanner pada lingkungan kantor BPS Provinsi Sulawesi Tengah utamanya
                        meningkatkan kinerja pegawai.</td>
                </tr>
                <tr class="subsubjudul">
                    <td>1.3.</td>
                    <td>Jadwal Kegiatan</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kegiatan pengadaan Personal Computer (PC) kantor BPS Provinsi Sulawesi Tengah dilaksanakan pada
                        rentang
                        bulan Oktober - November 2021.</td>
                </tr>
                <tr class="subjudul">
                    <td>II.</td>
                    <td>Spesifikasi</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Satu paket kegiatan pengadaan Personal Computer (PC) kantor BPS Provinsi Sulawesi Tengah,
                        direncanakan akan dilaksanakan oleh sub Koordinator pengadaan Barang da Jasa.</td>
                </tr>
                <tr class="subjudul">
                    <td>III.</td>
                    <td>Anggaran</td>
                </tr>
                <tr class="subsubjudul">
                    <td>3.1.</td>
                    <td>Ketersediaan biaya dalam POK adalah</td>
                </tr>
            </table>
            <table class="anggaran" style="border-collapse: collapse;">
                <tr>
                    <td>Akun</td>
                    <td>Rincian</td>
                    <td>Volume</td>
                    <td>Harga Satuan</td>
                    <td>Jumlah (Rp)</td>
                </tr>
                <tr>
                    <td>051</td>
                    <td style="font-weight: bold">Persiapan</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td rowspan="2">532111</td>
                    <td>Belanja Modal Peralatan dan Mesin</td>
                    <td></td>
                    <td></td>
                    <td>110.173.000</td>
                </tr>
                <tr>
                    <td>- Pengadaan PC</td>
                    <td>3 Unit</td>
                    <td>36.724.350</td>
                    <td>110.173.000</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="font-weight: bold; text-align: center" colspan="3">Jumlah</td>
                    <td style="font-weight: bold">110.173.000</td>
                </tr>
            </table>
            <table>
                <tr class="subsubjudul">
                    <td style="width: 5%">3.2.</td>
                    <td>Perkiraan Spesifikasi barang yang dibutuhkan adalah:</td>
                </tr>
            </table>
            <table class="anggaran" style="border-collapse: collapse;">
                <tr>
                    <td>No.</td>
                    <td>Deskripsi</td>
                    <td>Satuan (eksp/unit/set)</td>
                    <td>Volume</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>
                        <p>Proc 10th Generation Intel 4 Core i7</p>
                        <p>RAM 16GB DDR4</p>
                        <p>SSD 512GB + 1 TB HDD</p>
                        <p>NVIDIA GeForce RTX3050Ti 4GB</p>
                        <p>Windows 10 + Mic Office Original</p>
                        <p>Layar 21.5" FHD (1920x1080)</p>
                        <p>Gigabit LAN</p>
                        <p>Wireless Keyboard</p>
                        <p>Wireless Mouse</p>
                        <p>WiFi + Bluetooth</p>
                        <p>Garansi Minimal 1 Tahun</p>
                    </td>
                    <td>Unit</td>
                    <td>3</td>
                </tr>
            </table>
            <table>
                <tr class="subjudul">
                    <td style="width: 5%">IV. </td>
                    <td>Catatan</td>
                </tr>
                <tr>
                    <td></td>
                    <td>---</td>
                </tr>
            </table>
            <table class="ttd">
                <tr>
                    <td style="width: 50%"></td>
                    <td>
                        <p>Palu, 12 Oktober 2021</p>
                        <p>Koordinator Fungsi Integrasi Pengolahan dan Diseminasi Statistik</p>
                        <p style="margin-top: 2cm"></p>
                        <p style="font-weight: bold; border-bottom: 1px">Ir. I Nyoman Dwinda, M.Si.</p>
                        <p style="font-weight: bold;">NIP. 196410151994031001</p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
