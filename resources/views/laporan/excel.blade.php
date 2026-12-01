<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - Shanum Elektrik</title>
</head>
<body>
    <table border="1">
        <tr>
            <th colspan="6" style="font-size:14px; font-weight:bold;">LAPORAN PENJUALAN &amp; KEUANGAN - SHANUM ELEKTRIK</th>
        </tr>
        <tr>
            <td colspan="6">Periode: {{ $startDate }} s/d {{ $endDate }}</td>
        </tr>
        <tr></tr>
        <tr>
            <th>Total Pemasukan</th>
            <th>Pemasukan Penjualan Harian</th>
            <th>Pemasukan Lainnya</th>
            <th>Total Pengeluaran</th>
            <th colspan="2">Saldo / Arus Kas</th>
        </tr>
        <tr>
            <td>{{ (float) $ringkasan['pemasukan'] }}</td>
            <td>{{ (float) $ringkasan['pemasukan_penjualan'] }}</td>
            <td>{{ (float) $ringkasan['pemasukan_lainnya'] }}</td>
            <td>{{ (float) $ringkasan['pengeluaran'] }}</td>
            <td colspan="2">{{ (float) $ringkasan['saldo'] }}</td>
        </tr>
        <tr></tr>
        <tr>
            <th colspan="6">PENGELUARAN PER KATEGORI</th>
        </tr>
        <tr>
            <th colspan="4">Kategori</th>
            <th colspan="2">Total</th>
        </tr>
        @forelse($ringkasan['pengeluaran_per_kategori'] as $kategori => $total)
            <tr>
                <td colspan="4">{{ \App\Models\Pengeluaran::KATEGORI[$kategori] ?? ucfirst(str_replace('_', ' ', $kategori)) }}</td>
                <td colspan="2">{{ (float) $total }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada pengeluaran pada periode ini.</td>
            </tr>
        @endforelse
        <tr></tr>
        <tr>
            <th colspan="6">RINCIAN PEMASUKAN</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Sumber</th>
            <th>Keterangan</th>
            <th>Dicatat Oleh</th>
            <th>Jumlah</th>
        </tr>
        @forelse($daftarPemasukan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ ($item->tanggal ?? $item->created_at)->format('Y-m-d') }}</td>
                <td>{{ \App\Models\Pemasukan::SUMBER[$item->sumber] ?? ucfirst(str_replace('_', ' ', $item->sumber ?? '-')) }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td>{{ $item->user?->name ?? '-' }}</td>
                <td>{{ (float) $item->jumlah }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Tidak ada data pemasukan pada periode ini.</td>
            </tr>
        @endforelse
        <tr></tr>
        <tr>
            <th colspan="6">RINCIAN PENGELUARAN</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th>Dicatat Oleh</th>
            <th>Jumlah</th>
        </tr>
        @forelse($daftarPengeluaran as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ ($item->tanggal ?? $item->created_at)->format('Y-m-d') }}</td>
                <td>{{ \App\Models\Pengeluaran::KATEGORI[$item->kategori] ?? ucfirst(str_replace('_', ' ', $item->kategori ?? '-')) }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td>{{ $item->user?->name ?? '-' }}</td>
                <td>{{ (float) $item->jumlah }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Tidak ada data pengeluaran pada periode ini.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>