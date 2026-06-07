@extends('layouts.app', ['title' => 'Dashboard', 'heading' => 'Dashboard'])

@section('content')
<section class="grid">
    <div class="card"><div class="muted">Total Anggota</div><div class="num">{{ $totalAnggota }}</div></div>
    <div class="card"><div class="muted">Hadir Hari Ini</div><div class="num">{{ $hadirHariIni }}</div></div>
    <div class="card"><div class="muted">Belum Lunas</div><div class="num">{{ $belumLunas }}</div></div>
    <div class="card"><div class="muted">Total Kas Lunas</div><div class="num">Rp {{ number_format($totalKas, 0, ',', '.') }}</div></div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Anggota Terbaru</h2>
        <a class="btn small" href="{{ route('anggota.create') }}">Tambah</a>
    </div>
    <table>
        <thead><tr><th>Nama</th><th>NIM</th><th>Email</th></tr></thead>
        <tbody>
        @forelse ($anggotaTerbaru as $item)
            <tr><td>{{ $item->nama }}</td><td>{{ $item->nim }}</td><td>{{ $item->email }}</td></tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada data anggota.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Aktivitas Terbaru</h2>
        <div class="actions">
            <a class="btn small secondary" href="{{ route('kehadiran.index') }}">Kehadiran</a>
            <a class="btn small secondary" href="{{ route('pembayaran.index') }}">Pembayaran</a>
        </div>
    </div>
    <div class="grid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
        <div>
            <h3>Kehadiran</h3>
            <table>
                <tbody>
                @forelse ($kehadiranTerbaru as $item)
                    <tr><td>{{ $item->anggota->nama ?? '-' }}</td><td>{{ $item->tanggal?->format('d/m/Y') }}</td><td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td></tr>
                @empty
                    <tr><td class="muted">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div>
            <h3>Pembayaran</h3>
            <table>
                <tbody>
                @forelse ($pembayaranTerbaru as $item)
                    <tr><td>{{ $item->anggota->nama ?? '-' }}</td><td>{{ $item->bulan }} {{ $item->tahun }}</td><td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td></tr>
                @empty
                    <tr><td class="muted">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
