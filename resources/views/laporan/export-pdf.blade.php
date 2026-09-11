<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan {{ $reportLabel ?? 'Inventori' }}</title>
  @php
  $reportColors = match ($reportType ?? '') {
  'barang-masuk' => [
  'primary' => '#15803d',
  'primaryDark' => '#166534',
  'light' => '#f0fdf4',
  'border' => '#bbf7d0',
  'text' => '#166534',
  ],

  'barang-keluar' => [
  'primary' => '#b91c1c',
  'primaryDark' => '#991b1b',
  'light' => '#fef2f2',
  'border' => '#fecaca',
  'text' => '#991b1b',
  ],

  'stock-opname' => [
  'primary' => '#1d4ed8',
  'primaryDark' => '#1e40af',
  'light' => '#eff6ff',
  'border' => '#bfdbfe',
  'text' => '#1e40af',
  ],

  default => [
  'primary' => '#1f3d7a',
  'primaryDark' => '#1e3a70',
  'light' => '#f6f8fc',
  'border' => '#dfe3ec',
  'text' => '#1f2937',
  ],
  };
  @endphp
  <style>
    @page {
      margin: 90px 32px 70px 32px;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      font-size: 10.5px;
      color: #222;
    }

    /* ===== Header (repeats on every page) ===== */
    header {
      position: fixed;
      top: -70px;
      left: 0;
      right: 0;
      height: 70px;
    }

    .header-inner {
      display: table;
      width: 100%;
      border-bottom: 2px solid {{ $reportColors['primary'] }};
      padding-bottom: 8px;
    }

    .header-company {
      display: table-cell;
      vertical-align: middle;
      width: 70%;
    }

    .header-company .company-name {
      font-size: 15px;
      font-weight: bold;
      color: {{ $reportColors['primary'] }};
      margin: 0;
      letter-spacing: 0.3px;
    }

    .header-company .company-sub {
      font-size: 9px;
      color: #666;
      margin-top: 2px;
    }

    .header-doc {
      display: table-cell;
      vertical-align: middle;
      width: 30%;
      text-align: right;
    }

    .header-doc .doc-title {
      font-size: 12px;
      font-weight: bold;
      text-transform: uppercase;
      color: {{ $reportColors['primary'] }};
      margin: 0;
    }

    .header-doc .doc-meta {
      font-size: 8.5px;
      color: #888;
      margin-top: 2px;
    }

    /* ===== Footer (repeats on every page) ===== */
    footer {
      position: fixed;
      bottom: -55px;
      left: 0;
      right: 0;
      height: 55px;
      border-top: 1px solid #ccc;
      padding-top: 6px;
      font-size: 8.5px;
      color: #888;
    }

    .footer-inner {
      display: table;
      width: 100%;
    }

    .footer-left {
      display: table-cell;
      width: 60%;
    }

    .footer-right {
      display: table-cell;
      width: 40%;
      text-align: right;
    }

    /* ===== Body content ===== */
    .report-title {
      font-size: 14px;
      font-weight: bold;
      color: {{ $reportColors['primary'] }};
      margin: 0 0 2px 0;
      text-transform: uppercase;
    }

    .report-subtitle {
      font-size: 9.5px;
      color: #666;
      margin: 0 0 14px 0;
    }

    .info-box {
      width: 100%;
      border: 1px solid #dfe3ec;
      background: #f6f8fc;
      border-radius: 3px;
      padding: 8px 12px;
      margin-bottom: 14px;
      display: table;
    }

    .info-box .info-col {
      display: table-cell;
      width: 50%;
      font-size: 10px;
      vertical-align: top;
    }

    .info-box .info-label {
      color: #6b7280;
      display: inline-block;
      width: 80px;
    }

    .info-box .info-value {
      font-weight: bold;
      color: #1f2937;
    }

    /* ===== Table ===== */
    table.data-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 4px;
    }

    table.data-table thead th {
      background: {{ $reportColors['primary'] }};
      color: #fff;
      font-size: 9.5px;
      text-transform: uppercase;
      letter-spacing: 0.2px;
      padding: 7px 6px;
      text-align: left;
      border: 1px solid {{ $reportColors['primary'] }};
    }

    table.data-table tbody td {
      padding: 6px;
      border: 1px solid #e2e5eb;
      vertical-align: top;
      font-size: 10px;
    }

    table.data-table tbody tr:nth-child(even) {
      background: #f7f9fc;
    }

    table.data-table td.num {
      text-align: right;
      white-space: nowrap;
    }

    table.data-table td small {
      color: #888;
    }

    .empty-state {
      text-align: center;
      color: #999;
      padding: 24px 0;
      font-style: italic;
    }

    /* ===== Summary row ===== */
    .summary-note {
      margin-top: 6px;
      font-size: 9.5px;
      color: #666;
      text-align: right;
    }

    /* ===== Signature block ===== */
    .signature-wrap {
      width: 100%;
      display: table;
      margin-top: 48px;
    }

    .signature-col {
      display: table-cell;
      width: 33.33%;
      text-align: center;
      font-size: 10px;
      vertical-align: top;
    }

    .signature-col .sig-place-date {
      margin-bottom: 42px;
    }

    .signature-col .sig-role {
      color: #444;
    }

    .signature-col .sig-line {
      margin-top: 4px;
      border-top: 1px solid #333;
      width: 85%;
      margin-left: auto;
      margin-right: auto;
      padding-top: 3px;
      font-weight: bold;
    }

    .signature-col .sig-position {
      font-size: 9px;
      color: #777;
    }

    /* dompdf page numbering */
    .page-number:before {
      content: "Halaman " counter(page) " dari " counter(pages);
    }
  </style>
</head>

<body>

  <header>
    <div class="header-inner">
      <div class="header-company">
        <p class="company-name">{{'Sistem Stock IT' }}</p>
        <p class="company-sub">Laporan Manajemen Gudang &amp; Inventori</p>
      </div>
      <div class="header-doc">
        <p class="doc-title">Laporan {{ $reportLabel ?? 'Inventori' }}</p>
        <p class="doc-meta">Dicetak: {{ now()->translatedFormat('d M Y H:i') }}</p>
      </div>
    </div>
  </header>

  <footer>
    <div class="footer-inner">
      <div class="footer-left">
        Dokumen ini dihasilkan otomatis oleh sistem &mdash; sah tanpa cap basah jika telah ditandatangani.
      </div>
      <div class="footer-right page-number"></div>
    </div>
  </footer>

  <main>
    <p class="report-title">Laporan {{ $reportLabel ?? 'Inventori' }}</p>
    <p class="report-subtitle">Rekap transaksi {{ strtolower($reportLabel ?? 'inventori') }} berdasarkan periode yang
      dipilih</p>

    <div class="info-box">
      <div class="info-col">
        <span class="info-label">Jenis Laporan</span>
        <span class="info-value">{{ $reportLabel ?? '-' }}</span>
      </div>
      <div class="info-col">
        <span class="info-label">Periode</span>
        <span class="info-value">{{ $startDate ?? '-' }} s.d {{ $endDate ?? '-' }}</span>
      </div>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th style="width: 9%">Tanggal</th>
          <th style="width: 13%">Referensi</th>
          <th style="width: 22%">Barang</th>
          <th style="width: 8%" class="num">Jumlah</th>
          <th style="width: 8%">Satuan</th>
          <th style="width: 9%" class="num">Stok Sistem</th>
          <th style="width: 9%" class="num">Stok Fisik</th>
          <th style="width: 8%" class="num">Selisih</th>
          <th style="width: 14%">Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($rows as $row)
        <tr>
          <td>{{ $row['tanggal'] ?? '-' }}</td>
          <td>{{ $row['referensi'] ?? '-' }}</td>
          <td>
            {{ $row['barang'] ?? '-' }}
            @if (!empty($row['kode_barang']))
            <br><small>{{ $row['kode_barang'] }}</small>
            @endif
          </td>
          <td class="num">{{ $row['jumlah'] ?? '-' }}</td>
          <td>{{ $row['satuan'] ?? '-' }}</td>
          <td class="num">{{ $row['stok_sistem'] ?? '-' }}</td>
          <td class="num">{{ $row['stok_fisik'] ?? '-' }}</td>
          <td class="num">{{ $row['selisih'] ?? '-' }}</td>
          <td>{{ $row['status'] ?? '-' }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="empty-state">Tidak ada data untuk periode yang dipilih.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <p class="summary-note">Total {{ count($rows) }} baris data</p>

    <div class="signature-wrap">
      <div class="signature-col">
        <div class="sig-place-date">Semarang, {{ now()->translatedFormat('d F Y') }}</div>
        <div class="sig-role">Dibuat oleh</div>
        <div class="sig-line">&nbsp;</div>
        <div class="sig-position">Petugas Gudang</div>
      </div>
      <div class="signature-col">
        <div class="sig-place-date">&nbsp;</div>
        <div class="sig-role">Diperiksa oleh</div>
        <div class="sig-line">&nbsp;</div>
        <div class="sig-position">Admin Inventori</div>
      </div>
      <div class="signature-col">
        <div class="sig-place-date">&nbsp;</div>
        <div class="sig-role">Disetujui oleh</div>
        <div class="sig-line">&nbsp;</div>
        <div class="sig-position">Kepala Gudang</div>
      </div>
    </div>
  </main>

</body>

</html>