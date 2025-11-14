<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran PMR</title>
    <style>
        body {
            font-family: "DejaVu Sans", "Times New Roman", serif;
            font-size: 12px;
            color: #000;
            margin: 20px;
            line-height: 1.3;
        }

        .container {
            border: 1px solid #000;
            padding: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td, th {
            vertical-align: top;
        }

        .center {
            text-align: center;
        }

        .underline {
            text-decoration: underline;
        }

        .divider {
            border-top: 1px solid #000;
            margin: 5px 0 10px 0;
        }

        .section-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin: 10px 0;
        }

        .data-table td {
            padding: 2px 0;
        }

        .label {
            width: 30%;
            font-weight: bold;
        }

        .value {
            width: 70%;
        }

        .foto {
            border: 1px solid #000;
            width: 90px;
            height: 120px;
            text-align: center;
            line-height: 120px;
            background: #f4f4f4;
            font-size: 11px;
        }

        .alasan {
            border: 1px solid #000;
            min-height: 60px;
            padding: 5px;
        }

        .signature {
            margin-top: 5px;
            width: 100%;
        }

        .signature td {
    text-align: center;
    padding-top: 100px;
}


   
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <table width="100%">
        <tr>
            <td width="20%" class="center">
                <img src="{{ public_path('images/PMR-icon.png') }}" width="70" height="70">
            </td>
            <td width="60%" class="center">
                <h3 class="underline">FORMULIR PENDAFTARAN ANGGOTA</h3>
                <h4>PMR WIRA SMKN 1 DUKUHTURI</h4>
                <p>Jl. Karanganyar No.17 Kotak Pos & Telp. 351533 Kab. Tegal</p>
            </td>
            <td width="20%" class="center">
                <img src="{{ public_path('images/smekar-logo.jpeg') }}" width="70" height="70">
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Data Calon Anggota -->
    <div class="section-title">DATA CALON ANGGOTA</div>
    <table width="100%">
        <tr>
            <td width="30%" align="center">
                @if(isset($data->foto) && $data->foto && file_exists(storage_path('app/public/' . $data->foto)))
                    <img src="{{ storage_path('app/public/' . $data->foto) }}" width="90" height="120" style="border:1px solid #000;">
                @else
                    <div class="foto">Foto 3x4</div>
                @endif
            </td>
            <td width="70%">
                <table class="data-table" width="100%">
                    <tr><td class="label">Nama Lengkap</td><td class="value">: {{ $data->nama_lengkap ?? 'Margaretha arvani muupra' }}</td></tr>
                    <tr><td class="label">Nama Panggilan</td><td class="value">: {{ $data->nama_panggilan ?? 'Reta' }}</td></tr>
                    <tr><td class="label">TTL</td><td class="value">: {{ $data->ttl ?? 'Jakarta, 04 November 2007' }}</td></tr>
                    <tr><td class="label">Jenis Kelamin</td><td class="value">: {{ $data->jenis_kelamin ?? 'Perempuan' }}</td></tr>
                    <tr><td class="label">Agama</td><td class="value">: {{ $data->agama ?? 'Islam' }}</td></tr>
                    <tr><td class="label">Kelas</td><td class="value">: {{ $data->kelas ?? 'X AKL 1' }}</td></tr>
                    <tr><td class="label">No. HP</td><td class="value">: {{ $data->no_hp ?? '085633213188' }}</td></tr>
                    <tr><td class="label">Alamat</td><td class="value">: {{ $data->alamat ?? 'Jl. Arum blok B7 No 1k, kelurahan Randugunting, Tegal Selatan, Kota Tegal' }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Data Orang Tua -->
    <div class="section-title">DATA ORANG TUA</div>
    <table class="data-table" width="100%">
        <tr><td class="label">Nama Ayah</td><td class="value">: {{ $data->nama_ayah ?? 'Muupra' }}</td></tr>
        <tr><td class="label">Nama Ibu</td><td class="value">: {{ $data->nama_ibu ?? 'Gina Turroth' }}</td></tr>
        <tr><td class="label">No. HP</td><td class="value">: {{ $data->no_hp_ortu ?? '08884777681' }}</td></tr>
        <tr><td class="label">Alamat</td><td class="value">: {{ $data->alamat_ortu ?? 'Jl. Arum blok B7 No 1k, kelurahan Randugunting, Tegal Selatan, Kota Tegal' }}</td></tr>
    </table>

    <!-- Alasan -->
    <div class="section-title">Alasan Mengikuti Ekstrakurikuler PMR:</div>
    <div class="alasan">
        {{ $data->alasan ?? '' }}
    </div>

    <!-- Pernyataan -->
    <p style="text-align: justify; margin-top: 15px;">
        "Dengan ini saya mengajukan pendaftaran, dan saya berjanji akan menaati tata tertib yang ada di
        <strong>PMR WIRA SMKN 1 DUKUHTURI</strong>, mengikuti kegiatan PMR dengan baik, menjaga nama baik
        <strong>PMR WIRA SMKN 1 DUKUHTURI</strong> dan tidak akan keluar dari
        <strong>PMR WIRA SMKN 1 DUKUHTURI</strong> sebelum menyelesaikan kewajiban saya sebagai anggota."
    </p>

    <!-- Tanda Tangan -->
    <table class="signature">
        <tr>
            <td>Calon Anggota</td>
            <td>Orang Tua / Wali</td>
        </tr>
       
        <tr>
            <td>({{ $data->nama_lengkap ?? 'Margaretha arvani muupra' }})</td>
            <td>({{ $data->nama_ibu ?? 'Gina Turroth' }})</td>
        </tr>
    </table>
</div>
</body>
</html>
