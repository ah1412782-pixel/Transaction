@extends('layouts.customer')
@section('title', 'Customer dashboard')
@section('content')
<main class="page">
    <span class="eyebrow">Customer panel</span>
    <h1 class="title">Your transactions</h1>
    <p class="muted">Choose the transaction type you want to check.</p>
    <div class="card" style="max-width:760px;margin-top:24px"><span class="eyebrow">Current bank balance</span><div class="metric">{{ $bankBalance !== null ? 'Rials '.number_format((float) $bankBalance, 2) : 'Not set' }}</div></div>
    <section class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:760px">
        <div class="card"><div class="eyebrow">Money sent</div><h2 class="card-title">Outgoing transactions</h2><p class="muted">View outgoing transaction records.</p><a class="button" href="{{ route('customer.transactions.outgoing') }}">View outgoing transactions</a></div>
        <div class="card"><div class="eyebrow">Money received</div><h2 class="card-title">Incoming transactions</h2><p class="muted">View incoming transaction records.</p><a class="button" href="{{ route('customer.transactions.incoming') }}">View incoming transactions</a></div>
    </section>
</main>
@endsection
