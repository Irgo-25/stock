<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Inventori</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 11px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 6px;
      text-align: left;
      vertical-align: top;
    }

    th {
      background: #f4f4f4;
    }

    h2 {
      margin-bottom: 0;
    }
  </style>
</head>

<body>
  <h2>Laporan {{ $reportLabel ?? 'Inventori' }}</h2>
  <p>Periode: {{ $startDate }} s.d {{ $endDate }}</p>

  <table>
    <thead>
      <tr>
        {{-- <th>Jenis</th> --}}
        <th>Tanggal</th>
        <th>Referensi</th>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Satuan</th>
        <th>Stok Sistem</th>
        <th>Stok Fisik</th>
        <th>Selisih</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($rows as $row)
      <tr>
        {{-- <td>{{ $row['jenis'] }}</td> --}}
        <td>{{ $row['tanggal'] ?? '-' }}</td>
        <td>{{ $row['referensi'] ?? '-' }}</td>
        <td>{{ $row['barang'] ?? '-' }}<br><small>{{ $row['kode_barang'] ?? '-' }}</small></td>
        <td>{{ $row['jumlah'] ?? '-' }}</td>
        <td>{{ $row['satuan'] ?? '-' }}</td>
        <td>{{ $row['stok_sistem'] ?? '-' }}</td>
        <td>{{ $row['stok_fisik'] ?? '-' }}</td>
        <td>{{ $row['selisih'] ?? '-' }}</td>
        <td>{{ $row['status'] ?? '-' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>

</html>