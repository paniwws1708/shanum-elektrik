<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Keuangan - Shanum Elektrik</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; margin: 20px; }
        h2, h3 { margin: 0 0 8px 0; color: #162447; }
        .header { text-align: center; border-bottom: 2px solid #162447; padding-bottom: 10px; margin-bottom: 20px; }
        .header p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 7px 10px; text-align: left; }
        th { background-color: #162447; color: #fff; }
        tfoot td { background-color: #f3f4f6; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-grid { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary-grid td { width: 33.33%; background: #f9f9f9; border: 1px solid #ddd; padding: 10px; vertical-align: top; }
        .summary-label { font-size: 11px; color: #555; text-transform: uppercase; margin-bottom: 4px; }
        .summary-value { font-size: 15px; font-weight: bold; color: #162447; }
        .summary-sub { font-size: 11px; color: #555; margin-top: 4px; }
        .btn { display: inline-block; padding: 8px 15px; background: #162447; color: #fff; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .btn-secondary { background: #64748b; margin-left: 6px; }
        @media print { .no-print { display: none; } body { margin: 10px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 15px;">
        <button type="button" onclick="window.print()" class="btn">
            Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('admin.laporan.index', ['periode' => $periode, 'dari' => $startDate, 'sampai' => $endDate]) }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="header">
        <h2>SHANUM ELEKTRIK</h2>
        <p>Laporan Penjualan dan Keuangan Toko</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        <p style="font-size: 11px; color: #555;">Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value">Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</div>
                <div class="summary-sub">
                    Penjualan: Rp {{ number_format($ringkasan['pemasukan_penjualan'], 0, ',', '.') }}<br>
                    Lainnya: Rp {{ number_format($ringkasan['pemasukan_lainnya'], 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value">Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</div>
                <div class="summary-sub">{{ $daftarPengeluaran->count() }} catatan pengeluaran</div>
            </td>
            <td>
                <div class="summary-label">Saldo / Arus Kas</div>
                <div class="summary-value">Rp {{ number_format($ringkasan['saldo'], 0, ',', '.') }}</div>
                <div class="summary-sub">Pemasukan - Pengeluaran</div>
            </td>
        </tr>
    </table>

    @if(count($ringkasan['pengeluaran_per_kategori']) > 0)
        <h3>Ringkasan Pengeluaran Per Kategori</h3>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ringkasan['pengeluaran_per_kategori'] as $kategori => $total)
                    <tr>
                        <td>{{ \App\Models\Pengeluaran::KATEGORI[$kategori] ?? ucfirst(str_replace('_', ' ', $kategori)) }}</td>
                        <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h3>Rincian Pemasukan</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Sumber</th>
                <th>Keterangan</th>
                <th>Dicatat Oleh</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPemasukan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ ($item->tanggal ?? $item->created_at)->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\Pemasukan::SUMBER[$item->sumber] ?? ucfirst(str_replace('_', ' ', $item->sumber ?? '-')) }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ $item->user?->name ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pemasukan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($daftarPemasukan->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Total Pemasukan</td>
                    <td class="text-right">Rp {{ number_format($ringkasan['pemasukan'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <h3>Rincian Pengeluaran</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Dicatat Oleh</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPengeluaran as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ ($item->tanggal ?? $item->created_at)->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\Pengeluaran::KATEGORI[$item->kategori] ?? ucfirst(str_replace('_', ' ', $item->kategori ?? '-')) }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ $item->user?->name ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pengeluaran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($daftarPengeluaran->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Total Pengeluaran</td>
                    <td class="text-right">Rp {{ number_format($ringkasan['pengeluaran'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>