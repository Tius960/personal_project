@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Login Perpustakaan</h1>
        <p class="page-description">Masuk sebagai Admin, Kepala Sekolah, atau Anggota untuk melanjutkan ke dashboard.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/login" class="form-grid">
        @csrf
        @if($errors->any())
            <div class="flash" style="background:#fdecea;color:#611a15;border-color:#f5c2c7;">
                {{ $errors->first() }}
            </div>
        @endif
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        <div class="form-group"><label>Username</label><input type="text" name="username" maxlength="10" value="{{ old('username') }}" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" maxlength="8" required></div>
        <div><button class="btn">Masuk</button></div>
    </form>
</div>
@endsection