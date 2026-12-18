<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Customer panel') · Transaction</title>
    <link rel="stylesheet" href="{{ asset('css/panels.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('customer.dashboard')}}"><span class="brand-mark">T</span>Transaction</a>
    <nav class="nav">
        @if(auth('customer')->check())
            <span class="optional">{{ auth('customer')->user()->name }}</span>
            <a class="optional" href="{{ route('customer.dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('customer.logout') }}">@csrf<button class="button secondary" type="submit">Customer log out</button></form>
        @else
            <a class="button" href="{{ route('customer.login') }}">Customer login</a>
        @endif
    </nav>
</header>
@yield('content')
<footer class="footer">Transaction · Customer panel</footer>
</body>
</html>
