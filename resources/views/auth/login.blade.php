@extends($panel === 'admin' ? 'layouts.admin' : 'layouts.customer')
@section('title', ucfirst($panel).' login')
@section('content')
<main class="auth-shell"><section class="auth-card"><span class="eyebrow">{{ $panel === 'admin' ? 'Administration' : 'Customer account' }}</span><h1 class="title">{{ $panel === 'admin' ? 'Admin sign in' : 'Welcome back' }}</h1><p class="muted">Sign in to your {{ $panel }} account to continue.</p>
@if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route($panel.'.login.submit') }}">@csrf<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">@error('email')<div class="field-error">{{ $message }}</div>@enderror</div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password">@error('password')<div class="field-error">{{ $message }}</div>@enderror</div><div class="field" style="margin:10px 0"><label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Remember me</label></div><button class="button" type="submit">Sign in â†’</button></form>
@if($panel === 'customer')<p class="muted" style="text-align:center;margin:20px 0 0">New here? <a style="color:#126b50;font-weight:700" href="{{ route('customer.register') }}">Create a customer account</a></p>@endif</section></main>
@endsection


