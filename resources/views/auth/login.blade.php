@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="login-page">
    <div class="login-box">
        <h1>Login C19</h1>
        <div class="muted">Admin masuk ke dashboard pengelolaan. User masuk ke halaman pengunjung.</div>
        @include('layouts.flash')
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autofocus required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <label style="font-weight:400; display:flex; gap:8px; align-items:center;">
                <input type="checkbox" name="remember" value="1" style="width:auto;"> Ingat saya
            </label>
            <button class="btn" type="submit">Login</button>
            <div class="login-divider"><span>atau</span></div>
            <a class="btn secondary" href="{{ route('google.login') }}">Login / daftar dengan Google</a>
            <div class="muted">Belum punya akun user? <a class="text-link" href="{{ route('register') }}">Daftar di sini</a></div>
            <div class="login-hint">
                <strong>Admin:</strong> agus12345@gmail.com / agus1234<br>
                <strong>User:</strong> salim12345@gmail.com / salim12345
            </div>
        </form>
    </div>
</div>
@endsection
