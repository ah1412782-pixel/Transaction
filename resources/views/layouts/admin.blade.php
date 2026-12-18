<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin panel') · Transaction Admin</title>
    <link rel="stylesheet" href="{{ asset('css/panels.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ auth('admin')->check() ? route('admin.dashboard') : route('admin.login') }}"><span class="brand-mark">A</span>Transaction Admin</a>
    <nav class="nav">
        @if(auth('admin')->check())
            <span class="optional">{{ auth('admin')->user()->name }}</span>
            <a class="optional" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="button secondary" type="submit">Admin log out</button></form>
        @else
            <a class="button" href="{{ route('admin.login') }}">Admin login</a>
        @endif
    </nav>
</header>
@yield('content')
<footer class="footer">Transaction · Administration panel</footer>
</body>
</html>
