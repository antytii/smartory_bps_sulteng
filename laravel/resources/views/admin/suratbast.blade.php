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
            line-height: 1.3;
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

        .bast tr td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
        }

        .bast th {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .bast tr td p {
            margin: 0;
        }

        .ttd tr td p {
            margin: 0;
            text-align: center;
            font-weight: bold;
        }

        /* .nama {
            margin-left: 30px;
        } */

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
                <p style="margin-top: 0px">BERITA ACARA SERAH TERIMA</p>
                <p>NOMOR :
                    @php
                        setlocale(LC_ALL, 'IND');
                        $hariIni = new DateTime();
                    @endphp
                    @if (strlen($nomor) == 1)
                        00{{ $nomor }}/BAST/{{ strftime('%Y', $hariIni->getTimestamp()) }}
                    @elseif (strlen($nomor) == 2)
                        0{{ $nomor }}/BAST/{{ strftime('%Y', $hariIni->getTimestamp()) }}
                    @else
                        {{ $nomor }}/BAST/{{ strftime('%Y', $hariIni->getTimestamp()) }}
                    @endif
                </p>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td>Pada hari ini, {{ strftime('%A', $hariIni->getTimestamp()) }} tanggal {{ date('j') }} bulan
                {{ strftime('%B', $hariIni->getTimestamp()) }} tahun {{ date('Y') }}, kami
                yang bertanda
                tangan di bawah ini :</td>
        </tr>
    </table>
    <table class="nama">
        <tr>
            <td style="width: 30px"></td>
            <td style="width: 20px">I.</td>
            <td style="width: 25%">Nama</td>
            <td style="width: 2%">:</td>
            <td>
                @foreach ($chief as $ch)
                    @if ($ch->KodeFungsi == 1)
                        {{ $ch->Nama }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>NIP</td>
            <td>:</td>
            <td>
                @foreach ($chief as $ch)
                    @if ($ch->KodeFungsi == 1)
                        {{ $ch->NIP }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>Pangkat/Golongan</td>
            <td>:</td>
            <td>
                @foreach ($chief as $ch)
                    @if ($ch->KodeFungsi == 1)
                        {{ $ch->Pangkat }}/({{ $ch->Golongan }})
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>Jabatan</td>
            <td>:</td>
            <td>
                @foreach ($chief as $ch)
                    @if ($ch->KodeFungsi == 1)
                        {{ $ch->position->NamaJabatan }} {{ $ch->office->NamaKantor }}
                    @endif
                @endforeach
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="4">Selanjutnya disebut sebagai <b>PIHAK PERTAMA</b></td>
        </tr>
        <tr>
            <td></td>
            <td>II.</td>
            <td>Nama</td>
            <td>:</td>
            <td>{{ $owner->Nama }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>NIP</td>
            <td>:</td>
            <td>{{ $owner->NIP }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>Pangkat/Golongan</td>
            <td>:</td>
            <td>{{ $owner->Pangkat }}/({{ $owner->Golongan }})</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $owner->position->NamaJabatan }} {{ $owner->function_->Fungsi }}
                {{ $owner->office->NamaKantor }}</td>
        </tr>
        <tr>
            <td></td>
            <td colspan="4">Selanjutnya disebut sebagai <b>PIHAK KEDUA</b></td>
        </tr>
    </table>
    <table style="margin-bottom: 10px">
        <tr>
            <td> telah melakukan serah terima Barang Milik Negara berupa
                @foreach ($subcategories as $sc)
                    @if ($sc->KodeSubKategori == $request->KodeSubKategori)
                        {{ $sc->SubKategori }}
                    @endif
                @endforeach
                dengan ketentuan sebagaimana
                disebutkan dalam pasal-pasal dibawah ini.
            </td>
        </tr>
        <tr>
            <td style="text-align: center;"><b>PASAL 1</b></td>
        </tr>
        <tr>
            <td><b>PIHAK PERTAMA</b> menyerahkan dan <b>PIHAK KEDUA</b> menerima hak atas barang milik negara berupa :
            </td>
        </tr>
    </table>
    <table class="bast" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Barang/Kode Barang</th>
                <th>Volume (Unit)</th>
                <th>Merk/Type</th>
                <th>No. SN</th>
                <th>Nilai Perolehan/Unit (RP)</th>
                <th>Jumlah Nilai Perolehan (RP)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <p>(1)</p>
                </td>
                <td>(2)</td>
                <td>(3)</td>
                <td>(4)</td>
                <td>(5)</td>
                <td>(6)</td>
                <td>(7)</td>
            </tr>
            <tr>
                <td>1</td>
                <td>{{ $request->NamaBarang }}/{{ $invent->KodeBarang }}</td>
                <td>1</td>
                <td></td>
                <td>{{ $request->SerialNumber }}</td>
                <td>{{ $proc->HargaSatuan }}</td>
                <td>{{ $proc->HargaSatuan }}</td>
            </tr>
            <tr>
                <td colspan="6"><b>Total Nilai Perolehan (Rp)</b></td>
                <td><b>{{ $proc->HargaSatuan }}</b></td>
            </tr>
        </tbody>
    </table>
    <table style="margin-top: 10px">
        <tr>
            <td style="text-align: center"><b>PASAL 2</b></td>
        </tr>
        <tr>
            <td>Dengan ditandatanganinya Berita Acara Serah Terima ini, maka tanggung jawab atas pengurusan dan
                pengelolaan Barang Milik Negara sebagaimana tersebut dalam Pasal 1 beralih dari <b>PIHAK PERTAMA</b>
                kepada
                <b>PIHAK KEDUA</b>
            </td>
        </tr>
        <tr>
            <td style="text-align: center"><b>PASAL 3</b></td>
        </tr>
        <tr>
            <td>Berita Acara Serah Terima Barang Milik Negara ini dibuat sebagai bukti yang sah dalam rangkap 2 (dua)
                untuk dipergunakan sebagaimana mestinya.</td>
        </tr>
    </table>
    <table class="ttd" style="margin-top: 10px">
        <tr>
            <td style="width: 50%"></td>
            <td style="width: 50%"></td>
        </tr>
        <tr>
            <td>
                <p>PIHAK KEDUA</p>
                <p style="margin-top: 2cm"></p>
                <p style="font-weight: bold; border-bottom: 1px"><u>{{ $owner->Nama }}</u></p>
                <p style="font-weight: bold;">NIP. {{ $owner->NIP }}</p>
            </td>
            <td>
                <p>PIHAK PERTAMA</p>
                <p style="margin-top: 2cm"></p>
                @foreach ($chief as $ch)
                    @if ($ch->KodeFungsi == 1)
                        <p style="font-weight: bold; border-bottom: 1px"><u>{{ $ch->Nama }}</u></p>
                        <p style="font-weight: bold;">NIP. {{ $ch->NIP }}</p>
                    @endif
                @endforeach
            </td>
        </tr>
    </table>
</body>

</html>
