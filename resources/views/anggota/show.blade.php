@extends('layouts.app', ['title' => 'Detail Anggota', 'heading' => 'Detail Anggota'])

@section('content')
<section class="panel">
    <table>
        <tr><th>Nama</th><td>{{ $anggota->nama }}</td></tr>
        <tr><th>NIM</th><td>{{ $anggota->nim }}</td></tr>
        <tr><th>Email</th><td>{{ $anggota->email }}</td></tr>
        <tr><th>No. Telepon</th><td>{{ $anggota->no_telpon }}</td></tr>
        <tr><th>Alamat</th><td>{{ $anggota->alamat }}</td></tr>
    </table>
    <div class="actions" style="margin-top:16px;">
        <a class="btn" href="{{ route('anggota.edit', $anggota) }}">Edit</a>
        <a class="btn secondary" href="{{ route('anggota.index') }}">Kembali</a>
    </div>
</section>
@endsection
