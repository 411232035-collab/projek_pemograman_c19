@extends('user.layout', ['title' => "Dashboard Pengunjung KBGC C'19"])

@section('content')
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow">Dashboard Pengunjung</div>
        <h1>KBGC <span class="red">C'19</span></h1>
        <p class="lead">Ringkasan kegiatan, kehadiran, dan pembayaran anggota dengan tampilan elegan sesuai identitas hitam, emas, dan merah KBGC C'19.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
            <a class="btn" href="{{ route('user.pembayaran') }}">Bayar Virtual Account</a>
            <a class="btn ghost" href="{{ route('user.barcode') }}">Buka Barcode</a>
        </div>
    </div>
    <div class="hero-badge">
        <div class="crest">
            <div><strong>KBGC C'19</strong><small>Gajah Mada</small><span>C19</span><small>ARTA BASAWA</small></div>
        </div>
    </div>
</section>

<section class="grid">
    <div class="stat"><div class="label">Total Anggota</div><div class="value">{{ $totalAnggota }}</div></div>
    <div class="stat"><div class="label">Kas Terkumpul</div><div class="value">Rp {{ number_format($kasTerkumpul, 0, ',', '.') }}</div></div>
    <div class="stat"><div class="label">Tagihan Aktif</div><div class="value">Rp {{ number_format($tagihanAktif, 0, ',', '.') }}</div></div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Grafik Kegiatan</h2>
        <span class="label">Kehadiran dan pembayaran</span>
    </div>
    <div class="charts">
        <div>
            @foreach ($grafikKehadiran as $item)
                <div class="bar-row">
                    <div style="display:flex; justify-content:space-between; gap:12px;">
                        <strong>{{ $item['label'] }}</strong>
                        <span class="label">{{ $item['value'] }} data</span>
                    </div>
                    <div class="bar-line"><div class="bar-fill {{ $item['class'] }}" style="width: {{ max($item['percent'], 4) }}%;"></div></div>
                </div>
            @endforeach
        </div>
        <div>
            <div class="donut"></div>
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px; text-align:center;">
                @foreach ($grafikPembayaran as $item)
                    <div class="stat" style="box-shadow:none;"><div class="label">{{ $item['label'] }}</div><div class="value">{{ $item['value'] }}</div></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Pembayaran Terbaru</h2>
        <a class="btn ghost" href="{{ route('user.pembayaran') }}">Lihat VA</a>
    </div>
    <table>
        <thead><tr><th>Nama</th><th>Periode</th><th>Jumlah</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($pembayaranTerbaru as $item)
            <tr>
                <td>{{ $item->anggota->nama ?? 'Anggota' }}</td>
                <td>{{ $item->bulan }} {{ $item->tahun }}</td>
                <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="label">Belum ada data pembayaran. Menu pembayaran tetap bisa digunakan.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
