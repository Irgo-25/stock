<?php

namespace App\Support;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\StockOpnameDetail;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\LazyCollection;

/**
 * Satu-satunya tempat logika query + mapping laporan.
 * Dipakai oleh komponen Livewire (tampilan), controller (download) dan job (PDF besar).
 */
class LaporanReport
{
  public const TYPES = ['barang-masuk', 'barang-keluar', 'stock-opname'];
  public const PDF_QUEUE_THRESHOLD = 2000;

  public function __construct(
    public string $reportType = 'barang-masuk',
    public ?string $startDate = null,
    public ?string $endDate = null,
    public ?string $search = '',
  ) {
    $this->search = (string) $this->search;
  }

  public static function fromArray(array $filters): static
  {
    $type = in_array($filters['reportType'] ?? null, self::TYPES, true)
      ? $filters['reportType']
      : 'barang-masuk';

    return new static(
      $type,
      $filters['startDate'] ?? null,
      $filters['endDate'] ?? null,
      (string) ($filters['search'] ?? ''),
    );
  }

  public function toArray(): array
  {
    return [
      'reportType' => $this->reportType,
      'startDate' => $this->startDate,
      'endDate' => $this->endDate,
      'search' => $this->search,
    ];
  }

  public function label(): string
  {
    return match ($this->reportType) {
      'barang-keluar' => 'Barang Keluar',
      'stock-opname' => 'Stock Opname',
      default => 'Barang Masuk',
    };
  }

  public function headers(): array
  {
    return $this->reportType === 'stock-opname'
      ? ['Tanggal', 'Nama Opname', 'Kode Barang', 'Barang', 'Stok Sistem', 'Stok Fisik', 'Selisih', 'Status', 'Keterangan']
      : ['Tanggal', 'Kode Transaksi', 'Kode Barang', 'Barang', 'Jumlah', 'Satuan', 'Keterangan'];
  }

  public function values(array $row): array
  {
    return $this->reportType === 'stock-opname'
      ? [
        $row['tanggal'], $row['referensi'], $row['kode_barang'], $row['barang'],
        $row['stok_sistem'], $row['stok_fisik'], $row['selisih'], $row['status'], $row['keterangan'],
      ]
      : [
        $row['tanggal'], $row['referensi'], $row['kode_barang'], $row['barang'],
        $row['jumlah'], $row['satuan'], $row['keterangan'],
      ];
  }

  public function fileName(string $extension): string
  {
    return 'laporan-' . str($this->reportType)->slug('-') . '-' . now()->format('YmdHis') . '.' . $extension;
  }

  public function pdfData(): array
  {
    return [
      'rows' => $this->rows(),
      'startDate' => $this->startDate,
      'endDate' => $this->endDate,
      'reportLabel' => $this->label(),
      'reportType' => $this->reportType,
    ];
  }

  /* ------------------------------------------------------------------ */
  /* Query                                                               */
  /* ------------------------------------------------------------------ */

  public function query(): Builder
  {
    return match ($this->reportType) {
      'barang-keluar' => $this->barangKeluarQuery(),
      'stock-opname' => $this->stockOpnameQuery(),
      default => $this->barangMasukQuery(),
    };
  }

  public function count(): int
  {
    return $this->query()->count();
  }

  public function paginate(int $perPage = 25): LengthAwarePaginator
  {
    return $this->query()
      ->paginate($perPage)
      ->through(fn($item) => $this->toRow($item));
  }

  /** Streaming: hanya 1000 model di memori pada satu waktu. */
  public function lazyRows(): LazyCollection
  {
    $query = $this->query();
    // Tie-breaker agar chunking deterministik (tidak ada baris dobel/hilang).
    $query->orderBy($query->getModel()->getQualifiedKeyName());

    return $query->lazy(1000)->map(fn($item) => $this->toRow($item));
  }

  public function rows(): array
  {
    return $this->lazyRows()->values()->all();
  }

  protected function barangMasukQuery(): Builder
  {
    $query = BarangMasuk::query()->with(['barang', 'satuan']);

    return $this->between($query, 'tanggal_masuk')
      ->when($this->search, fn($q) => $q->where(fn($q) => $q
        ->where('kode_transaksi', 'like', $this->prefix())
        ->orWhere('kode_barang', 'like', $this->prefix())
        ->orWhere('keterangan', 'like', $this->contains())
        ->orWhereHas('barang', fn($q) => $q->where('nama_barang', 'like', $this->contains()))))
      ->orderByDesc('tanggal_masuk');
  }

  protected function barangKeluarQuery(): Builder
  {
    $query = BarangKeluar::query()->with(['barang', 'satuan']);

    return $this->between($query, 'tanggal_keluar')
      ->when($this->search, fn($q) => $q->where(fn($q) => $q
        ->where('kode_transaksi', 'like', $this->prefix())
        ->orWhere('kode_barang', 'like', $this->prefix())
        ->orWhere('keterangan', 'like', $this->contains())
        ->orWhereHas('barang', fn($q) => $q->where('nama_barang', 'like', $this->contains()))))
      ->orderByDesc('tanggal_keluar');
  }

  protected function stockOpnameQuery(): Builder
  {
    return StockOpnameDetail::query()
      ->with(['stockOpname', 'barang'])
      ->whereHas('stockOpname', fn($q) => $this->between($q, 'tanggal_opname'))
      ->when($this->search, fn($q) => $q->where(fn($q) => $q
        ->where('kode_barang', 'like', $this->prefix())
        ->orWhere('keterangan', 'like', $this->contains())
        ->orWhereHas('barang', fn($q) => $q->where('nama_barang', 'like', $this->contains()))
        ->orWhereHas('stockOpname', fn($q) => $q->where('nama_opname', 'like', $this->contains()))))
      ->orderByDesc('created_at');
  }

  /** Pengganti whereDate(): tetap memakai index kolom tanggal. */
  protected function between(Builder $query, string $column): Builder
  {
    return $query
      ->when($this->startDate, fn($q) => $q->where($column, '>=', $this->startDate . ' 00:00:00'))
      ->when($this->endDate, fn($q) => $q->where($column, '<=', $this->endDate . ' 23:59:59'));
  }

  protected function prefix(): string
  {
    return $this->escapeLike($this->search) . '%';
  }

  protected function contains(): string
  {
    return '%' . $this->escapeLike($this->search) . '%';
  }

  protected function escapeLike(string $value): string
  {
    return addcslashes($value, '%_\\');
  }

  /* ------------------------------------------------------------------ */
  /* Mapping + sanitasi (sekali saja, di sini)                           */
  /* ------------------------------------------------------------------ */

  public function toRow(Model $item): array
  {
    $s = fn($value) => self::sanitize($value);

    return match ($this->reportType) {
      'barang-keluar' => [
        'tanggal' => $item->tanggal_keluar?->toDateString(),
        'referensi' => $s($item->kode_transaksi),
        'kode_barang' => $s($item->kode_barang),
        'barang' => $s($item->barang?->nama_barang),
        'jumlah' => $item->jumlah_keluar,
        'satuan' => $s($item->satuan?->nama_satuan),
        'keterangan' => $s($item->keterangan),
      ],
      'stock-opname' => [
        'tanggal' => $item->stockOpname?->tanggal_opname?->toDateString(),
        'referensi' => $s($item->stockOpname?->nama_opname),
        'kode_barang' => $s($item->kode_barang),
        'barang' => $s($item->barang?->nama_barang),
        'stok_sistem' => $item->stok_sistem,
        'stok_fisik' => $item->stok_fisik,
        'selisih' => $item->selisih,
        'status' => $s($item->stockOpname?->status),
        'keterangan' => $s($item->keterangan ?: $item->stockOpname?->keterangan),
      ],
      default => [
        'tanggal' => $item->tanggal_masuk?->toDateString(),
        'referensi' => $s($item->kode_transaksi),
        'kode_barang' => $s($item->kode_barang),
        'barang' => $s($item->barang?->nama_barang),
        'jumlah' => $item->jumlah_masuk,
        'satuan' => $s($item->satuan?->nama_satuan),
        'keterangan' => $s($item->keterangan),
      ],
    };
  }

  public static function sanitize(mixed $value): mixed
  {
    if ($value === null || is_bool($value) || is_int($value) || is_float($value)) {
      return $value;
    }

    $text = (string) $value;

    if (!mb_check_encoding($text, 'UTF-8')) {
      $previous = mb_substitute_character();
      mb_substitute_character('none');
      $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
      mb_substitute_character($previous);
    }

    return $text;
  }
}