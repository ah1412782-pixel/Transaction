<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer portal · Transaction</title>
    <link rel="stylesheet" href="{{ asset('css/panels.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">T</span>Transaction</a>
    <nav class="nav"><a class="button" href="{{ route('customer.login') }}">Customer login</a></nav>
</header>
<main class="page">
    <section class="hero">
        <span class="eyebrow">Customer portal</span>
        <h1>Your account,<br><span style="color:#126b50">all in one place.</span></h1>
        <p>Sign in to view your customer account, or create an account to get started.</p>
        <div class="actions"><a class="button" href="{{ route('customer.login') }}">Customer sign in</a><a class="button secondary" href="{{ route('customer.register') }}">Create account</a></div>
    </section>
    <section class="grid">
        <div class="card"><div class="eyebrow">Your account</div><h3 class="card-title">Customer panel</h3><p class="muted">Access your customer dashboard with your registered email and password.</p><a class="muted" href="{{ route('customer.login') }}">Go to customer login</a></div>
        <div class="card"><div class="eyebrow">New customer</div><h3 class="card-title">Create an account</h3><p class="muted">Register with your name, email address and a password.</p><a class="muted" href="{{ route('customer.register') }}">Register now</a></div>
        <div class="card"><div class="eyebrow">Secure access</div><h3 class="card-title">Private customer sign in</h3><p class="muted">Your customer account has its own login and logout.</p></div>
    </section>
</main>
<footer class="footer">Transaction · Customer portal</footer>
</body>
</html>
