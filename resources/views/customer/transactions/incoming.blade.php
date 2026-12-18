@extends('layouts.customer')
@section('title', 'Incoming transactions')
@section('content')
<main class="page">
    <span class="eyebrow">Customer panel · Incoming</span>
    <h1 class="title">Incoming transactions</h1>
    <p class="muted">Incoming transactions are listed below. Select View details for the full transaction details and image.</p>
    <div class="table-wrap"><table><thead><tr><th>Date and time</th><th>Withdrawal (USD)</th><th>Status</th><th>Details</th></tr></thead><tbody>
        @forelse($transactions as $transaction)
            <tr><td>{{ $transaction->transaction_datetime->format('M j, Y g:i A') }}</td><td>USD {{ number_format((float) $transaction->withdrawal_amount, 2) }}</td><td><span class="badge">{{ $transaction->status }}</span></td><td><button type="button" class="button secondary record-trigger" data-id="{{ $transaction->transaction_id }}" data-withdrawal="{{ number_format((float) $transaction->withdrawal_amount, 2) }}" data-fee="{{ number_format((float) $transaction->service_fee, 2) }}" data-estimated="{{ number_format((float) $transaction->estimated_amount_received, 2) }}" data-type="{{ $transaction->transaction_type }}" data-status="{{ $transaction->status }}" data-date="{{ $transaction->transaction_datetime->format('M j, Y') }}" data-time="{{ $transaction->transaction_datetime->format('g:i A') }}" data-note="{{ $transaction->note }}" data-preview="{{ route('customer.transactions.incoming.preview', $transaction) }}" data-is-image="{{ in_array(\Illuminate\Support\Facades\Storage::disk('local')->mimeType($transaction->file_path), ['image/jpeg', 'image/png'], true) ? '1' : '0' }}">View details</button></td></tr>
        @empty<tr><td colspan="4" class="muted">No incoming transactions are available.</td></tr>@endforelse
    </tbody></table></div><div class="card" style="margin-top:16px"><strong>Total estimated amount received:</strong> USD {{ number_format((float) $amountTotal, 2) }}</div><div class="pagination">{{ $transactions->links() }}</div>
    <div class="pagination">{{ $transactions->links() }}</div>
</main>
<dialog class="record-dialog" id="incoming-dialog"><div class="record-dialog-head"><div><span class="eyebrow">Transaction details</span><h2 class="title" style="font-size:24px">Incoming transaction</h2></div><button class="button secondary" type="button" data-close>Close</button></div><dl class="record-details"><dt>Transaction ID</dt><dd data-detail="id"></dd><dt>Withdrawal amount (USD)</dt><dd>USD <span data-detail="withdrawal"></span></dd><dt>Service fee (USD)</dt><dd>USD <span data-detail="fee"></span></dd><dt>Estimated amount received (USD)</dt><dd>USD <span data-detail="estimated"></span></dd><dt>Transaction type</dt><dd data-detail="type"></dd><dt>Status</dt><dd data-detail="status"></dd><dt>Date</dt><dd data-detail="date"></dd><dt>Time</dt><dd data-detail="time"></dd><dt>Note</dt><dd class="note-value" data-detail="note"></dd></dl><img class="transaction-image" id="incoming-image" alt="Transaction image" hidden></dialog>
<script>
document.querySelectorAll('.record-trigger').forEach((button) => button.addEventListener('click', () => { const dialog = document.getElementById('incoming-dialog'); ['id','withdrawal','fee','estimated','type','status','date','time','note'].forEach((key) => { dialog.querySelector(`[data-detail="${key}"]`).textContent = button.dataset[key]; }); const image=dialog.querySelector('#incoming-image'); image.hidden=button.dataset.isImage !== '1'; image.src=image.hidden ? '' : button.dataset.preview; dialog.showModal(); }));
document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
</script>
@endsection
