@extends('layouts.app', ['title' => 'Data Anggota', 'heading' => 'Data Anggota'])

@section('content')
<section class="panel">
    <div class="panel-head">
        <div class="muted">Kelola data anggota C19.</div>
        <a class="btn" href="{{ route('anggota.create') }}">Tambah Anggota</a>
    </div>
    <table>
        <thead><tr><th>Nama</th><th>NIM</th><th>Email</th><th>No. Telepon</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($anggota as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nim }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->no_telpon }}</td>
                <td>
                    <div class="actions">
                        <a class="btn small secondary" href="{{ route('anggota.show', $item) }}">Detail</a>
                        <a class="btn small secondary" href="{{ route('anggota.edit', $item) }}">Edit</a>
                        <form method="post" action="{{ route('anggota.destroy', $item) }}" onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf @method('delete')
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">Belum ada data anggota.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $anggota->links() }}</div>
</section>
@endsection
