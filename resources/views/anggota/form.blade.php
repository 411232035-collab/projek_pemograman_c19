@csrf
<div class="form-grid">
    <div class="field">
        <label for="nama">Nama</label>
        <input id="nama" name="nama" value="{{ old('nama', $anggota->nama ?? '') }}">
    </div>
    <div class="field">
        <label for="nim">NIM</label>
        <input id="nim" name="nim" value="{{ old('nim', $anggota->nim ?? '') }}">
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $anggota->email ?? '') }}">
    </div>
    <div class="field">
        <label for="no_telpon">No. Telepon</label>
        <input id="no_telpon" name="no_telpon" value="{{ old('no_telpon', $anggota->no_telpon ?? '') }}">
    </div>
    <div class="field full">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
    </div>
</div>
<div class="actions" style="margin-top:16px;">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn secondary" href="{{ route('anggota.index') }}">Kembali</a>
</div>
