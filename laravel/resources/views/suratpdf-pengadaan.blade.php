<!DOCTYPE html>

<head>
    <title>Surat</title>
    <style>
        @page {
            margin: 0px;
        }

        body {
            margin: 0px;
        }

        body {
            background-color: #fff;
            margin-top: 2.03cm;
            margin-left: 2.03cm;
            margin-bottom: 2.03cm;
            margin-right: 1.9cm;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #000;
            height: 27.94cm;
            width: 17.59cm !important;
        }

        td {
            word-wrap: break-word;
        }

        body tr td {
            /* padding: 5px 0; */
            color: #000;
            vertical-align: top;
            line-height: 1.5;
            text-align: justify;
        }

        .info tr td {
            line-height: 2;
        }

        .logo {
            height: 2.03cm;
            margin-top: -2.03cm;
        }

        .logo tr td {
            padding-top: 35px;
        }

        body table {
            /* margin: 11pt; */
            border: dimgrey;
            width: 100%;
            /* table-layout: fixed; */
        }

        body .textbps {
            font-size: 13pt;
            color: #2E74B5;
            font-style: italic;
            font-weight: bold;
            font-family: Arial, Helvetica, sans-serif;
            padding-left: 10px;
            vertical-align: middle
                /* padding-left: 20px; */
        }

        body .textbps p {
            margin-bottom: -7px
        }

        body .judul p {
            margin-bottom: -10px;
        }

        .judul {
            margin-bottom: 20px;
            margin-top: 10pt;
        }

        /* .surat .textbps p {
            margin-top: -15px;
        } */

        body .judul tr td {
            font-weight: bold;
            color: #000;
            text-align: center !important;
        }

        .subjudul td {
            font-weight: bold;
            padding-top: 15px;
        }

        .subsubjudul td {
            padding-top: 10px;
        }

        .subtitle td {
            font-weight: bold;
            padding-top: 5px;
        }

        .anggaran tr td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .anggaran tr td p {
            margin: 0;
        }

        .ttd tr td p {
            margin: 0;
            text-align: center
        }
    </style>
</head>

<body>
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
                {{-- <p>PERMINTAAN PENGADAAN PERSONAL COMPUTER (PC) BPS PROVINSI SULAWESI TENGAH</p> --}}
                <p>{{ $request->Nama }}</p>
                <p>TAHUN ANGGARAN {{ date('Y', $tanggal) }}</p>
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
            <td>
                @foreach ($offices as $off)
                @if ($off->KodeWilayah == $request->KodeWilayah)
                {{ $off->NamaKantor }}
                @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td>Unit Eselon III</td>
            <td>:</td>
            <td>
                @foreach ($functions as $fun)
                @if ($fun->KodeFungsi == $request->KodeFungsi)
                {{ $fun->Fungsi }}
                @endif
                @endforeach
            </td>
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
            <td>Pengadaan
                @foreach ($subcategories as $sub)
                @if ($sub->KodeSubKategori == $request->KodeSubKategori)
                {{ $sub->SubKategori }}
                @endif
                @endforeach
            </td>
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
                transformasi. Transformasi diperlukan untuk meningkat efektifitas dan efisiensi dalam melakukan suatu
                proses dan peningkatan kinerja. Transformasi teknologi menjadi leading innovation dalam menghadapi
                disruption era, dimana setiap kegiatan dapat dilakukan secara fleksible baik secara tempat maupun waktu
                dengan hasil yang optimal. Untuk mendukung transformasi teknologi dalam mendukung kegiatan perkantoran,
                diperlukan sistem terintegrasi dan aplikasi penunjang. Selain itu dukungan sarana dan prasarana sangat
                penting dalam mewujudkan efektifitas dan efisiensi kinerja. Dengan cepat nya perubahan teknologi
                dibutuhkan penyesuian sarana dan prasarana, salah satu nya perangkat yang dibutuhkan adalah Personal
                Computer (PC) dengan spesifikasi mumpuni yang dapat digunakan untuk pengembangan aplikasi, designing dan
                rendering video, design graphis serta multimedia high tech. Dengan era multimedia dan sosial media
                publisitas dan penyebaran informasi tidak terlepas pemanfaatan video dan infografis, Badan Pusat
                Statistik perlu melakukan tranformasi mewujudkan lembaga penyedia data yang informatif, sehingga
                penyampaian data dan informasi lebih mudah tersampaikan ke masyarakat dan konsumen data. Peran PC dengan
                speksifikasi mumpuni dalam kegiatan perkantoran sangat penting terutama untuk peningkatan kinerja
                pegawai, rancangan publisitas, pengelolaan dan pengolahan data dan informasi. Untuk itu dibutuhkan
                perangkat yang mutakhir dengan spesifikasi yang dapat menyesuaikan kebutuhan terkini untuk mendukung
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
            <td>Maksud dari kegiatan pengadaan ini secara umum adalah untuk memudahkan kerja pegawai dalam proses
                pengelolaan data dan informasi, publisitas, perancagan video dan infografis sehingga dapat meningkatkan
                kinerja pegawai di lingkungan
                @foreach ($offices as $off)
                @if ($off->KodeWilayah == $request->KodeWilayah)
                {{ $off->NamaKantor }}
                @endif
                @endforeach
            </td>
        </tr>
        <tr class="subtitle">
            <td></td>
            <td>Tujuan</td>
        </tr>
        <tr>
            <td></td>
            <td>Tujuan kegiatan pengadaan
                @foreach ($subcategories as $sub)
                @if ($sub->KodeSubKategori == $request->KodeSubKategori)
                {{ $sub->SubKategori }}
                @endif
                @endforeach
                pada lingkungan kantor
                @foreach ($offices as $off)
                @if ($off->KodeWilayah == $request->KodeWilayah)
                {{ $off->NamaKantor }}
                @endif
                @endforeach
                utamanya
                meningkatkan kinerja pegawai.</td>
        </tr>
        <tr class="subsubjudul">
            <td>1.3.</td>
            <td>Jadwal Kegiatan</td>
        </tr>
        <tr>
            <td></td>
            <td>Kegiatan pengadaan
                @foreach ($subcategories as $sub)
                @if ($sub->KodeSubKategori == $request->KodeSubKategori)
                {{ $sub->SubKategori }}
                @endif
                @endforeach
                kantor
                @foreach ($offices as $off)
                @if ($off->KodeWilayah == $request->KodeWilayah)
                {{ $off->NamaKantor }}
                @endif
                @endforeach
                dilaksanakan pada
                bulan {{ date('F Y', $tanggal) }}</td>
        </tr>
        <tr class="subjudul">
            <td>II.</td>
            <td>Spesifikasi</td>
        </tr>
        <tr>
            <td></td>
            <td>Satu paket kegiatan pengadaan
                @foreach ($subcategories as $sub)
                @if ($sub->KodeSubKategori == $request->KodeSubKategori)
                {{ $sub->SubKategori }}
                @endif
                @endforeach
                kantor
                @foreach ($offices as $off)
                @if ($off->KodeWilayah == $request->KodeWilayah)
                {{ $off->NamaKantor }}
                @endif
                @endforeach
                , direncanakan akan dilaksanakan oleh sub Koordinator pengadaan Barang dan Jasa.</td>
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
            <td>{{ $request->Harga }}</td>
        </tr>
        <tr>
            <td>- Pengadaan
                @foreach ($subcategories as $sub)
                @if ($sub->KodeSubKategori == $request->KodeSubKategori)
                {{ $sub->SubKategori }}
                @endif
                @endforeach
            </td>
            <td>{{ $request->Jumlah }} Unit</td>
            <td>{{ $request->HargaSatuan }}</td>
            <td>{{ $request->Harga }}</td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight: bold; text-align: center" colspan="3">Jumlah</td>
            <td style="font-weight: bold">{{ $request->Harga }}</td>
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
                {{-- <p>{{ $request->Processor1 }}</p>
                <p>{{ $request->RAM }}</p>
                <p>{{ $request->SSD }}</p>
                <p>{{ $request->GraphicsIntegrated }}</p>
                <p>{{ $request->OS1 }}</p>
                <p>{{ $request->UkuranLayar1 }}</p>
                <p>{{ $request->LAN1 }}</p> --}}
                @foreach (array_reverse($request->NamaSpek) as $index => $NamaSpek)
                    <p>{{ $NamaSpek }} {{ $request->Spek[$index] }}</p>
                @endforeach
                <p>Wireless Keyboard</p>
                <p>Wireless Mouse</p>
                <p>WiFi + Bluetooth</p>
                <p>Garansi Minimal 1 Tahun</p>
                {{-- @if ($request->NamaSpek)
                    @php
                        $NamaSpek = $request->NamaSpek;
                        $Spek = $request->Spek;
                    @endphp
                    @for ($count = 0; $count < count($NamaSpek); $count)
                        <p>{{ $NamaSpek[$count] }} {{ $Spek[$count] }}</p>
                    @endfor
                @endif --}}
            </td>
            <td>Unit</td>
            <td>{{ $request->Jumlah }}</td>
        </tr>
    </table>
    <table>
        <tr class="subjudul">
            <td style="width: 5%">IV. </td>
            <td>Catatan</td>
        </tr>
        <tr>
            <td></td>
            <td>
                @if ($request->Catatan)
                {{ $request->Catatan }}
                @else
                ---
                @endif
            </td>
        </tr>
    </table>
    <table class="ttd">
        <tr>
            <td style="width: 50%"></td>
            <td>
                <p>
                    @foreach ($offices as $off)
                    @if ($off->KodeWilayah == $request->KodeWilayah)
                    {{ $off->Kabkot }}
                    @endif
                    @endforeach
                , {{ date('j F Y', $tanggal) }}</p>
                <p>Koordinator
                    @foreach ($functions as $fun)
                    @if ($fun->KodeFungsi == $request->KodeFungsi)
                    {{ $fun->Fungsi }}
                    @endif
                    @endforeach
                </p>
                <p style="margin-top: 2cm"></p>
                <p style="font-weight: bold; border-bottom: 1px">
                    @foreach ($employees as $emp)
                    @if ($emp->KodeWilayah == $request->KodeWilayah)
                    @if ($emp->KodeFungsi == $request->KodeFungsi)
                    @if ($emp->KodeJabatan == 3)
                    {{ $emp->Nama }}
                </p>
                <p style="font-weight: bold;">NIP. {{ $emp->NIP }}</p>
                @else
                ---
                </p>
                <p style="font-weight: bold;">NIP. ---</p>
                @endif
                @endif
                @endif
                @endforeach
            </td>
        </tr>
    </table>
</body>

</html>
