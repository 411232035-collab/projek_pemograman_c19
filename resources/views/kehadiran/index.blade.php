@extends('layouts.app', ['title' => 'Data Kehadiran', 'heading' => 'Data Kehadiran'])

@section('content')
<section class="panel">
    <div class="panel-head">
        <form class="actions" method="get">
            <select name="anggota_id">
                <option value="">Semua anggota</option>
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" @selected(request('anggota_id') == $a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            <select name="status">
                <option value="">Semua status</option>
                @foreach (['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'sakit' => 'Sakit', 'izin' => 'Izin'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn secondary" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('kehadiran.create') }}">Tambah Kehadiran</a>
    </div>
    <table>
        <thead><tr><th>Anggota</th><th>Tanggal</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($kehadiran as $item)
            <tr>
                <td>{{ $item->anggota->nama ?? '-' }}</td>
                <td>{{ $item->tanggal?->format('d/m/Y') }}</td>
                <td><span class="badge {{ $item->status === 'hadir' ? 'ok' : ($item->status === 'tidak_hadir' ? 'danger' : 'warn') }}">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span></td>
                <td>{{ $item->keterangan ?: '-' }}</td>
                <td>
                    <div class="actions">
                        <a class="btn small secondary" href="{{ route('kehadiran.show', $item) }}">Detail</a>
                        <a class="btn small secondary" href="{{ route('kehadiran.edit', $item) }}">Edit</a>
                        <form method="post" action="{{ route('kehadiran.destroy', $item) }}" onsubmit="return confirm('Hapus data kehadiran ini?')">
                            @csrf @method('delete')
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">Belum ada data kehadiran.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $kehadiran->links() }}</div>
</section>
@endsection
