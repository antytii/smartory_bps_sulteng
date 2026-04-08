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
            margin-top: 0.5cm;
            margin-left: 0.5cm;
            margin-bottom: 0.5cm;
            margin-right: 0.5cm;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: #000;
            height: 10cm;
            width: 9cm !important;
            /* border: #000;
            border-width: medium; */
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
            height: 1cm;
            margin-top: 0.1cm;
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

        .bast {
            border-collapse: collapse;
            position: relative;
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

        .bast tr th p {
            padding: 0;
            padding-top: 2px;
            padding-bottom: 2px;
            margin: 0;
        }

        .bast tr td img {
            padding: 3px;
        }

        .bast tr td p {
            text-align: left;
            padding: 3px;
            margin: 0;
        }

    </style>
</head>

<body>
    <div id="sticker">
        <table class="bast">
            <colgroup>
                <col width="20%">
                <col width="40%">
                <col width="40%">
            </colgroup>
            <thead>
                <tr>
                    <th><img class="logo"
                            src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('/images/bps.png'))) }}">
                    </th>
                    <th colspan="2">
                        <p>BADAN PUSAT STATISTIK</p>
                        <p>KodeBarang.Tahun</p>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2">
                        <p>Nama Barang</p>
                        <p style="position: absolute; bottom: 0;">Merk: Merk</p>
                    </td>
                    <td><img
                            src="data:image/png;base64, {{ base64_encode(QrCode::format('png')->size(75)->generate('http://127.0.0.1:8000/inventory-detail/')) }}">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
