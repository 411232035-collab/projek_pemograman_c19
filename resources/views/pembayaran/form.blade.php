@csrf
<div class="form-grid">
    <div class="field">
        <label for="anggota_id">Anggota</label>
        <select id="anggota_id" name="anggota_id">
            <option value="">Pilih anggota</option>
            @foreach ($anggota as $a)
                <option value="{{ $a->id }}" @selected(old('anggota_id', $pembayaran->anggota_id ?? '') == $a->id)>{{ $a->nama }} - {{ $a->nim }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="jumlah">Jumlah</label>
        <input id="jumlah" name="jumlah" type="number" min="0" step="1000" value="{{ old('jumlah', $pembayaran->jumlah ?? '') }}">
    </div>
    <div class="field">
        <label for="tanggal_bayar">Tanggal Bayar</label>
        <input id="tanggal_bayar" name="tanggal_bayar" type="date" value="{{ old('tanggal_bayar', isset($pembayaran) ? $pembayaran->tanggal_bayar?->format('Y-m-d') : now()->toDateString()) }}">
    </div>
    <div class="field">
        <label for="bulan">Bulan</label>
        <select id="bulan" name="bulan">
            @foreach ($bulan as $b)
                <option value="{{ $b }}" @selected(old('bulan', $pembayaran->bulan ?? date('F')) === $b)>{{ $b }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="tahun">Tahun</label>
        <select id="tahun" name="tahun">
            @foreach ($tahun as $t)
                <option value="{{ $t }}" @selected(old('tahun', $pembayaran->tahun ?? date('Y')) == $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="lunas" @selected(old('status', $pembayaran->status ?? 'belum_lunas') === 'lunas')>Lunas</option>
            <option value="belum_lunas" @selected(old('status', $pembayaran->status ?? 'belum_lunas') === 'belum_lunas')>Belum lunas</option>
            <option value="terlambat" @selected(old('status', $pembayaran->status ?? 'belum_lunas') === 'terlambat')>Terlambat</option>
        </select>
    </div>
    <div class="field full">
        <label for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $pembayaran->keterangan ?? '') }}</textarea>
    </div>
</div>
<div class="actions" style="margin-top:16px;">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn secondary" href="{{ route('pembayaran.index') }}">Kembali</a>
</div>
