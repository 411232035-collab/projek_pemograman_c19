@extends('layouts.app', ['title' => 'Detail Kehadiran', 'heading' => 'Detail Kehadiran'])

@section('content')
<section class="panel">
    <table>
        <tr><th>Anggota</th><td>{{ $kehadiran->anggota->nama ?? '-' }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $kehadiran->tanggal?->format('d/m/Y') }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst(str_replace('_', ' ', $kehadiran->status)) }}</td></tr>
        <tr><th>Keterangan</th><td>{{ $kehadiran->keterangan ?: '-' }}</td></tr>
    </table>
    <div class="actions" style="margin-top:16px;">
        <a class="btn" href="{{ route('kehadiran.edit', $kehadiran) }}">Edit</a>
        <a class="btn secondary" href="{{ route('kehadiran.index') }}">Kembali</a>
    </div>
</section>
@endsection
