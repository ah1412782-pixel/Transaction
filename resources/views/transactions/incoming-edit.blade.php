@extends('layouts.admin')
@section('title', 'Edit incoming transaction')
@section('content')
<main class="page">
    <span class="eyebrow">Administration · Transactions</span><h1 class="title">Edit incoming transaction</h1>
    <section class="auth-card" style="width:min(100%,760px);margin:26px auto 0">
        @if($errors->any())<div class="alert">Please review the highlighted fields.</div>@endif
        <form method="POST" action="{{ route('admin.incoming-transactions.update', $transaction) }}" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr));margin:0;gap:0 18px">
                <div class="field"><label for="transaction_id">Transaction ID</label><input id="transaction_id" name="transaction_id" type="text" maxlength="100" value="{{ old('transaction_id', $transaction->transaction_id) }}" required>@error('transaction_id')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_datetime">Date and time</label><input id="transaction_datetime" name="transaction_datetime" type="datetime-local" value="{{ old('transaction_datetime', $transaction->transaction_datetime->format('Y-m-d\\TH:i')) }}" required>@error('transaction_datetime')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="withdrawal_amount">Withdrawal amount (USD)</label><input id="withdrawal_amount" name="withdrawal_amount" type="number" min="0.01" step="0.01" value="{{ old('withdrawal_amount', $transaction->withdrawal_amount) }}" required>@error('withdrawal_amount')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="service_fee">Service fee (USD)</label><input id="service_fee" name="service_fee" type="number" min="0" step="0.01" value="{{ old('service_fee', $transaction->service_fee) }}" required>@error('service_fee')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="estimated_amount_received">Estimated amount received (USD)</label><input id="estimated_amount_received" name="estimated_amount_received" type="number" min="0" step="0.01" value="{{ old('estimated_amount_received', $transaction->estimated_amount_received) }}" required>@error('estimated_amount_received')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="transaction_type">Transaction type</label><input id="transaction_type" name="transaction_type" type="text" maxlength="100" value="{{ old('transaction_type', $transaction->transaction_type) }}" required>@error('transaction_type')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="status">Status</label><select id="status" name="status" required>@foreach(['Pending', 'Processing', 'Completed', 'Failed'] as $status)<option value="{{ $status }}" @selected(old('status', $transaction->status) === $status)>{{ $status }}</option>@endforeach</select>@error('status')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field" style="grid-column:1/-1"><label for="note">Note (optional)</label><textarea id="note" name="note" rows="4" maxlength="5000">{{ old('note', $transaction->note) }}</textarea>@error('note')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="file">Replace image (optional)</label><input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">@error('file')<div class="field-error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="card"><span class="muted">Current image</span><img class="transaction-image" src="{{ route('admin.incoming-transactions.preview', $transaction) }}" alt="Current transaction image"></div>
            <div class="actions"><button class="button" type="submit">Save changes</button><a class="button secondary" href="{{ route('admin.incoming-transactions.index') }}">Cancel</a></div>
        </form>
    </section>
</main>
@endsection

