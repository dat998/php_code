<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #172033;
            background: #f4f7fb;
        }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            background: #ffffff;
            border-bottom: 1px solid #d9e2ef;
        }
        .brand { font-weight: 700; color: #172033; }
        .nav { display: flex; align-items: center; gap: 14px; }
        .shell {
            width: min(100% - 32px, 980px);
            margin: 48px auto;
        }
        .auth-card, .panel {
            width: min(100%, 420px);
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #d9e2ef;
            border-radius: 8px;
            padding: 28px;
            box-shadow: 0 14px 35px rgba(17, 24, 39, 0.08);
        }
        .panel {
            width: min(100%, 720px);
        }
        h1 {
            margin: 0 0 8px;
            font-size: 26px;
            line-height: 1.25;
        }
        .muted { margin: 0 0 24px; color: #667085; }
        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 700;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            height: 42px;
            padding: 8px 11px;
            border: 1px solid #b8c3d4;
            border-radius: 6px;
            background: #ffffff;
        }
        input:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }
        .field { margin-bottom: 16px; }
        .error {
            margin-top: 6px;
            color: #b42318;
            font-size: 13px;
        }
        .actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 22px;
        }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 15px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
        }
        .button:hover { background: #1d4ed8; text-decoration: none; }
        .button-secondary {
            background: #e8eef7;
            color: #172033;
        }
        .button-secondary:hover { background: #d9e2ef; }
        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #475467;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name', 'Laravel') }}</a>
        <nav class="nav">
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-secondary" type="submit">Đăng xuất</button>
                </form>
            @else
                <a href="{{ route('login') }}">Đăng nhập</a>
                <a class="button" href="{{ route('register') }}">Đăng ký</a>
            @endauth
        </nav>
    </header>

    <main class="shell">
        @yield('content')
    </main>
</body>
</html>
