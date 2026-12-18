@extends('layouts.admin')
@section('title', 'Edit outgoing transaction')
@section('content')
<main class="page">
    <span class="eyebrow">Administration · Transactions</span><h1 class="title">Edit outgoing transaction</h1>
    <section class="auth-card" style="width:min(100%,760px);margin:26px auto 0">
        @if($errors->any())<div class="alert">Please review the highlighted fields.</div>@endif
        <form method="POST" action="{{ route('admin.transactions.update', $transaction) }}" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin:0;gap:0 18px">
                <div class="field"><label for="transaction_time">Time</label><input id="transaction_time" name="transaction_time" type="time" value="{{ old('transaction_time', substr($transaction->transaction_time, 0, 5)) }}" required>@error('transaction_time')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_date">Date</label><input id="transaction_date" name="transaction_date" type="date" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required>@error('transaction_date')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="bank_name">Bank name</label><input id="bank_name" name="bank_name" type="text" maxlength="150" value="{{ old('bank_name', $transaction->bank_name) }}" required>@error('bank_name')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="recipient_name">Name</label><input id="recipient_name" name="recipient_name" type="text" maxlength="150" value="{{ old('recipient_name', $transaction->recipient_name) }}" required>@error('recipient_name')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="account_no">Account no</label><input id="account_no" name="account_no" type="text" maxlength="64" value="{{ old('account_no', $transaction->account_no) }}" required>@error('account_no')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="rupees">Rupees (PKR)</label><input id="rupees" name="rupees" type="number" min="0.01" step="0.01" value="{{ old('rupees', $transaction->rupees) }}" required>@error('rupees')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field" style="grid-column:1/-1"><label for="note">Note (optional)</label><textarea id="note" name="note" rows="4" maxlength="5000">{{ old('note', $transaction->note) }}</textarea>@error('note')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="file">Replace image (optional)</label><input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">@error('file')<div class="field-error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="card"><span class="muted">Current image</span><img class="transaction-image" src="{{ route('admin.transactions.preview', $transaction) }}" alt="Current transaction image"></div>
            <div class="actions"><button class="button" type="submit">Save changes</button><a class="button secondary" href="{{ route('admin.transactions.index') }}">Cancel</a></div>
        </form>
    </section>
</main>
@endsection
