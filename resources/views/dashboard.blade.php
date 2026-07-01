@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
    <section class="panel">
        <h1>Xin chào, {{ auth()->user()->name }}</h1>
        <p class="muted">Bạn đã đăng nhập thành công.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button" type="submit">Đăng xuất</button>
        </form>
    </section>
@endsection
