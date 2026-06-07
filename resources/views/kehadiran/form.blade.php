@csrf
<div class="form-grid">
    <div class="field">
        <label for="anggota_id">Anggota</label>
        <select id="anggota_id" name="anggota_id">
            <option value="">Pilih anggota</option>
            @foreach ($anggota as $a)
                <option value="{{ $a->id }}" @selected(old('anggota_id', $kehadiran->anggota_id ?? '') == $a->id)>{{ $a->nama }} - {{ $a->nim }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="tanggal">Tanggal</label>
        <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', isset($kehadiran) ? $kehadiran->tanggal?->format('Y-m-d') : now()->toDateString()) }}">
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach (['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'sakit' => 'Sakit', 'izin' => 'Izin'] as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $kehadiran->status ?? 'hadir') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field full">
        <label for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $kehadiran->keterangan ?? '') }}</textarea>
    </div>
</div>
<div class="actions" style="margin-top:16px;">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn secondary" href="{{ route('kehadiran.index') }}">Kembali</a>
</div>
