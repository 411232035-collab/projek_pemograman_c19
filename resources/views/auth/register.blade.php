@extends('layouts.app', ['title' => 'Daftar User'])

@section('content')
<div class="login-page">
    <div class="login-box">
        <h1>Daftar User</h1>
        <div class="muted">Buat akun pengguna untuk masuk ke halaman pengunjung C19.</div>
        @include('layouts.flash')
        <form method="post" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>
            <button class="btn" type="submit">Daftar User</button>
            <div class="login-divider"><span>atau</span></div>
            <a class="btn secondary" href="{{ route('google.login') }}">Daftar / login dengan Google</a>
            <div class="muted">Sudah punya akun? <a class="text-link" href="{{ route('login') }}">Login</a></div>
        </form>
    </div>
</div>
@endsection
