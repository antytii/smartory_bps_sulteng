<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Kendali - {{ $inventory->KodeBarang }}</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12px; 
            color: #000;
            padding: 20px;
        }
        .header { 
            display: flex; 
            align-items: center; 
            border-bottom: 2px solid black; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
        }
        .logo { height: 60px; margin-right: 20px;}
        .title { text-align: center; flex-grow: 1; margin-right: 80px;}
        .title h2 { margin: 0; padding: 0; font-size: 16px; text-decoration: underline; font-weight: bold;}
        .title p { margin: 5px 0 0 0; font-size: 12px; font-weight: normal; }
        
        .info-table { width: 100%; margin-bottom: 20px; border: none; }
        .info-table td { padding: 4px; vertical-align: bottom; }
        .border-dotted { border-bottom: 1px dotted black; font-weight: bold; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px;}
        .data-table th, .data-table td { border: 1px solid black; padding: 6px; text-align: center; }
        .data-table th { background-color: #f2f2f2; font-size: 11px;}
        .text-left { text-align: left !important; }
        
        @media print {
            @page { size: landscape; }
            body { padding: 0; margin: 10mm; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div>
           <img src="{{ asset('images/bps.png') }}" class="logo" alt="Logo BPS">
        </div>
        <div class="title">
            <h2>KARTU PERSEDIAAN BARANG PAKAI HABIS (ATK / ARK)</h2>
            <p>BADAN PUSAT STATISTIK PROVINSI SULAWESI TENGAH</p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%">Nama Barang</td>
            <td width="2%">:</td>
            <td width="33%" class="border-dotted">{{ $inventory->NamaBarang }}</td>
            <td width="15%">Halaman</td>
            <td width="2%">:</td>
            <td width="33%" class="border-dotted">1</td>
        </tr>
        <tr>
            <td>Kode Barang</td>
            <td>:</td>
            <td class="border-dotted">{{ $inventory->KodeBarang }}</td>
            <td>Merk / Type</td>
            <td>:</td>
            <td class="border-dotted">{{ $inventory->Merk ?? '-' }}</td>
        </tr>
        <tr>
            <td>Satuan Barang</td>
            <td>:</td>
            <td class="border-dotted">Unit</td>
            <td>Tahun Pengadaan</td>
            <td>:</td>
            <td class="border-dotted">{{ $inventory->procurement ? $inventory->procurement->TanggalPengadaan->format('Y') : '-' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="12%">Tgl M/K</th>
                <th rowspan="2" width="33%">Uraian Pemasukan / Pengeluaran / Perbaikan</th>
                <th colspan="3">Mutasi</th>
                <th rowspan="2" width="20%">Keterangan / No. Bukti</th>
            </tr>
            <tr>
                <th width="10%">Masuk (M)</th>
                <th width="10%">Keluar (K)</th>
                <th width="10%">Sisa</th>
            </tr>
        </thead>
        <tbody>
            @php $sisa = 0; @endphp
            @foreach($history as $index => $item)
                @php
                    // Menghitung akumulasi sisa barang
                    $sisa = $sisa + $item->masuk - $item->keluar;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td class="text-left">{{ $item->uraian }}</td>
                    <td>{{ $item->masuk > 0 ? $item->masuk : '-' }}</td>
                    <td>{{ $item->keluar > 0 ? $item->keluar : '-' }}</td>
                    <td>{{ $sisa }}</td>
                    <td class="text-left">{{ $item->keterangan }}</td>
                </tr>
            @endforeach
            
            @if(count($history) == 0)
                <tr>
                    <td colspan="7" style="padding: 15px;">Belum ada mutasi/riwayat tercatat.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div style="text-align: right; width: 100%; margin-top: 40px; padding-right: 50px;">
        <p>Palu, {{ date('d F Y') }}</p>
        <p style="margin-bottom: 70px;">Penanggung Jawab,</p>
        <p><strong>........................................</strong></p>
    </div>

</body>
</html>