@extends('layouts.admin')
@section('title', 'Current bank balance')
@section('content')
<main class="page">
    <span class="eyebrow">Administration · Bank settings</span>
    <h1 class="title">Current bank balance</h1>
    <p class="muted">Add an amount to the current bank balance. The existing total will be increased.</p>
    <section class="auth-card narrow" style="margin-top:26px">
        @if(session('success'))<div class="card" style="color:#126b50;margin-bottom:16px">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert">{{ $errors->first('balance') }}</div>@endif
        <form method="POST" action="{{ route('admin.bank-balance.update') }}">@csrf @method('PUT')
            <div class="card" style="margin-bottom:18px"><span class="muted">Current total</span><div class="metric">{{ $balance !== null ? 'Rials '.number_format((float) $balance, 2) : 'Not set' }}</div></div>
            <div class="field"><label for="amount">Amount to add (Rials)</label><input id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" placeholder="0.00" required>@error('amount')<div class="field-error">{{ $message }}</div>@enderror</div>
            <button class="button" type="submit">Add amount</button>
        </form>
    </section>
</main>
@endsection
