<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Lembar Disposisi</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            vertical-align: middle;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        @foreach ($disposisi as $item)
            <table class="table">
                <tr>
                    <td colspan="2" style="font-weight: bold; font-size: 16px;">PT. JTAB (PERSERODA) <br>
                        <span style="font-weight: normal; font-size: 12px;">
                            Gd. Dekranasda Lt.7, Jl. Pahlawan No 8, Semarang, Jawa Tengah
                        </span>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" style="text-align: center; vertical-align: middle; font-weight: bold; font-size: 16px;">LEMBAR DISPOSISI</td>
                </tr>

                <tr>
                    <td class="bold" width="30%">Tanggal/Nomor</td>
                    <td>{{ $item->tanggal_surat }} / {{ $item->nomor_surat }}</td>
                </tr>

                <tr>
                    <td class="bold">Asal Surat</td>
                    <td>{{ $item->asal_surat }}</td>
                </tr>

                <tr>
                    <td class="bold">Isi Ringkas</td>
                    <td>{{ $item->isi_disposisi }}</td>
                </tr>

                <tr>
                    <td class="bold">Diterima Tanggal</td>
                    <td>{{ $item->tanggal_disposisi }}</td>
                </tr>

                <tr>
                    <td colspan="2">
                        <table width="100%">
                            <tr>
                                <td width="50%">
                                    <strong>Isi Disposisi:</strong><br>
                                    {{ $item->isi_disposisi }}<br>
                                    <strong>Sifat:</strong> {{ $item->sifat_disposisi }}
                                </td>
                                <td width="50%">
                                    <strong>Diteruskan Kepada:</strong><br>
                                    {{ $datapenggunasistem->firstWhere('id', $item->diteruskan_kepada)->nama_kadiv ?? 'Tidak ditemukan' }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>
            <br>
        @endforeach
    </div>
</body>

</html>