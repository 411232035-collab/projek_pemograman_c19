@extends('layouts.app', ['title' => 'Detail Pembayaran', 'heading' => 'Detail Pembayaran'])

@section('content')
<section class="panel">
    <table>
        <tr><th>Anggota</th><td>{{ $pembayaran->anggota->nama ?? '-' }}</td></tr>
        <tr><th>Jumlah</th><td>Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td></tr>
        <tr><th>Periode</th><td>{{ $pembayaran->bulan }} {{ $pembayaran->tahun }}</td></tr>
        <tr><th>Tanggal Bayar</th><td>{{ $pembayaran->tanggal_bayar?->format('d/m/Y') }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst(str_replace('_', ' ', $pembayaran->status)) }}</td></tr>
        <tr><th>Keterangan</th><td>{{ $pembayaran->keterangan ?: '-' }}</td></tr>
    </table>
    <div class="actions" style="margin-top:16px;">
        <a class="btn" href="{{ route('pembayaran.edit', $pembayaran) }}">Edit</a>
        <a class="btn secondary" href="{{ route('pembayaran.index') }}">Kembali</a>
    </div>
</section>
@endsection
