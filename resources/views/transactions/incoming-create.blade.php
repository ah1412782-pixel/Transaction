@extends('layouts.admin')
@section('title', 'New incoming transaction')
@section('content')
<main class="page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
        <div><span class="eyebrow">Administration · Transactions</span><h1 class="title">Add incoming transaction</h1><p class="muted">Enter the transaction details and attach its supporting file.</p></div>
        <a class="button secondary" href="{{ route('admin.incoming-transactions.index') }}">View transactions</a>
    </div>
    <section class="auth-card" style="width:min(100%,760px);margin:26px auto 0">
        @if($errors->any())<div class="alert">Please review the highlighted fields.</div>@endif
        <form method="POST" action="{{ route('admin.incoming-transactions.store') }}" enctype="multipart/form-data">@csrf
            <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin:0;gap:0 18px">
                <div class="field"><label for="transaction_id">Transaction ID</label><input id="transaction_id" name="transaction_id" type="text" maxlength="100" value="{{ old('transaction_id') }}" required>@error('transaction_id')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_datetime">Date and time</label><input id="transaction_datetime" name="transaction_datetime" type="datetime-local" value="{{ old('transaction_datetime', now()->format('Y-m-d\\TH:i')) }}" required>@error('transaction_datetime')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="withdrawal_amount">Withdrawal amount (USD)</label><input id="withdrawal_amount" name="withdrawal_amount" type="number" min="0.01" step="0.01" value="{{ old('withdrawal_amount') }}" required>@error('withdrawal_amount')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="service_fee">Service fee (USD)</label><input id="service_fee" name="service_fee" type="number" min="0" step="0.01" value="{{ old('service_fee', '0.00') }}" required>@error('service_fee')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="estimated_amount_received">Estimated amount received (USD)</label><input id="estimated_amount_received" name="estimated_amount_received" type="number" min="0" step="0.01" value="{{ old('estimated_amount_received') }}" required>@error('estimated_amount_received')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_type">Transaction type</label><input id="transaction_type" name="transaction_type" type="text" maxlength="100" value="{{ old('transaction_type') }}" placeholder="e.g. Bank transfer" required>@error('transaction_type')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="status">Status</label><select id="status" name="status" required><option value="">Select status</option>@foreach(['Pending', 'Processing', 'Completed', 'Failed'] as $status)<option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>@endforeach</select>@error('status')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field" style="grid-column:1/-1"><label for="note">Note (optional)</label><textarea id="note" name="note" rows="4" maxlength="5000" placeholder="Add any extra information">{{ old('note') }}</textarea>@error('note')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="file">Image upload</label><input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>@error('file')<div class="field-error">{{ $message }}</div>@enderror</div>
            </div>
            <p class="muted" style="font-size:13px">Accepted image types: JPG, PNG · Maximum file size 10 MB</p>
            <button class="button" type="submit">Save incoming transaction</button>
        </form>
    </section>
</main>
@endsection


