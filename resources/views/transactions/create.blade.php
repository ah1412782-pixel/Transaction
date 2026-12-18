@extends('layouts.admin')
@section('title', 'New outgoing transaction')
@section('content')
<main class="page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
        <div><span class="eyebrow">Administration · Transactions</span><h1 class="title">Add outgoing transaction</h1><p class="muted">Enter the transfer details and attach its supporting file.</p></div>
        <a class="button secondary" href="{{ route('admin.transactions.index') }}">View transactions</a>
    </div>
    <section class="auth-card" style="width:min(100%,760px);margin:26px auto 0">
        @if($errors->any())<div class="alert">Please review the highlighted fields.</div>@endif
        <form method="POST" action="{{ route('admin.transactions.store') }}" enctype="multipart/form-data">@csrf
            <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin:0;gap:0 18px">
                <div class="field"><label for="transaction_time">Time</label><input id="transaction_time" name="transaction_time" type="time" value="{{ old('transaction_time', now()->format('H:i')) }}" required>@error('transaction_time')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_date">Date</label><input id="transaction_date" name="transaction_date" type="date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required>@error('transaction_date')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="bank_name">Bank name</label><input id="bank_name" name="bank_name" type="text" maxlength="150" value="{{ old('bank_name') }}" placeholder="e.g. Meezan Bank" required>@error('bank_name')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="recipient_name">Name</label><input id="recipient_name" name="recipient_name" type="text" maxlength="150" value="{{ old('recipient_name') }}" required>@error('recipient_name')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="account_no">Account no/IBAN</label><input id="account_no" name="account_no" type="text" maxlength="64" value="{{ old('account_no') }}" required>@error('account_no')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="rupees">Rupees (PKR)</label><input id="rupees" name="rupees" type="number" min="0.01" step="0.01" value="{{ old('rupees') }}" placeholder="0.00" required>@error('rupees')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field" style="grid-column:1/-1"><label for="note">Note (optional)</label><textarea id="note" name="note" rows="4" maxlength="5000" placeholder="Add any extra information">{{ old('note') }}</textarea>@error('note')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="file">Image upload</label><input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>@error('file')<div class="field-error">{{ $message }}</div>@enderror</div>
            </div>
            <p class="muted" style="font-size:13px">Accepted image types: JPG, PNG · Maximum file size 10 MB</p>
            <button class="button" type="submit">Save outgoing transaction →</button>
        </form>
    </section>
</main>
@endsection

