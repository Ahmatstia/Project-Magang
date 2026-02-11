<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Surat Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 6px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN SURAT KELUAR</h1>
        <h3>Dinas Perindustrian dan Perdagangan</h3>
        <p>Tanggal Export: {{ $tanggal_export }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Perihal</th>
                <th>Kepada</th>
                <th>Klasifikasi</th>
                <th>Kode</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surat as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->nomor_surat }}</td>
                <td>{{ $s->tanggal_surat->format('d/m/Y') }}</td>
                <td>{{ $s->perihal }}</td>
                <td>{{ $s->kepada }}</td>
                <td>{{ $s->klasifikasi->nama ?? '-' }}</td>
                <td>{{ $s->klasifikasi->kode ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Total Surat: {{ $total }} dokumen</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>