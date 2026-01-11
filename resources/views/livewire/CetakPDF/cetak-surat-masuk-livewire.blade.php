<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Data Surat Masuk</title>
    <style>
        @page {
        size: A4 landscape;
        margin: 20px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }
        
        .header {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Rekap Data Surat Masuk</h1>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Agenda <br> Tanggal Agenda</th>
                <th>Nomor Surat <br> Tanggal Surat </th>
                <th>Asal Surat <br> Tujuan Surat</th>
                <th>Perihal</th>
                <th>Sifat <br> Surat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suratmasuk as $suratmasuk)
                <tr>
                    <td>{{ $loop->iteration }}.</td>
                    <td>{{ $suratmasuk->nomor_agenda }} <br> {{ $suratmasuk->tanggal_agenda }}</td>
                    <td>{{ $suratmasuk->nomor_surat }} <br> {{ $suratmasuk->tanggal_surat }} </td>
                    <td>{{ $suratmasuk->asal_surat }} <br> {{ $suratmasuk->penerima ? $suratmasuk->penerima->nama : '-' }}</td>
                    <td>{{ $suratmasuk->perihal }}</td>
                    <td>{{ $suratmasuk->sifat_surat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
