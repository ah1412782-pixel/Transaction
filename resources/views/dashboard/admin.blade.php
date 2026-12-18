@extends('layouts.admin')
@section('title', 'Admin dashboard')
@section('content')
<main class="page">
    <span class="eyebrow">Administration · Overview</span>
    <h1 class="title">Good to see you, {{ auth('admin')->user()->name }}.</h1>
    <p class="muted">Manage customer accounts and transaction records.</p>
    <section class="grid" style="grid-template-columns:minmax(260px,420px)">
        <div class="card"><span class="muted">Current bank balance</span><div class="metric">{{ $bankBalance !== null ? 'Rials '.number_format((float) $bankBalance, 2) : 'Not set' }}</div><a class="button secondary" style="margin-top:16px" href="{{ route('admin.bank-balance.edit') }}">Add balance</a></div>
    </section>
    <div class="actions" style="margin-top:20px;flex-wrap:wrap"><a class="button" href="{{ route('admin.transactions.create') }}">+ Outgoing transaction</a><a class="button" href="{{ route('admin.incoming-transactions.create') }}">+ Incoming transaction</a><a class="button secondary" href="{{ route('admin.transactions.index') }}">View outgoing</a><a class="button secondary" href="{{ route('admin.incoming-transactions.index') }}">View incoming</a></div>
    
</main>
@endsection


