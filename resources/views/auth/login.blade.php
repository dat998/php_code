@extends('layouts.app', ['title' => 'Đăng nhập'])

@section('content')
    <section class="auth-card">
        <h1>Đăng nhập</h1>
        <p class="muted">Nhập email và mật khẩu của bạn.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Ghi nhớ đăng nhập
            </label>

            <div class="actions">
                <a href="{{ route('register') }}">Chưa có tài khoản?</a>
                <button class="button" type="submit">Đăng nhập</button>
            </div>
        </form>
    </section>
@endsection
