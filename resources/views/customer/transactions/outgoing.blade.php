@extends('layouts.customer')
@section('title', 'My outgoing transactions')
@section('content')
<main class="page">
    <span class="eyebrow">Customer panel · Outgoing</span><h1 class="title">Outgoing transactions</h1><p class="muted">Select a record to view its details.</p>
    <div class="table-wrap"><table><thead><tr><th>Date and time</th><th>Name</th><th>Bank</th><th>Amount (PKR)</th><th>Details</th></tr></thead><tbody>
        @forelse($transactions as $transaction)
            <tr><td>{{ $transaction->transaction_date->format('M j, Y') }} {{ substr($transaction->transaction_time, 0, 5) }}</td><td>{{ $transaction->recipient_name }}</td><td>{{ $transaction->bank_name }}</td><td>PKR {{ number_format((float) $transaction->rupees, 2) }}</td><td><button type="button" class="button secondary record-trigger" data-date="{{ $transaction->transaction_date->format('M j, Y') }}" data-time="{{ substr($transaction->transaction_time, 0, 5) }}" data-name="{{ $transaction->recipient_name }}" data-bank="{{ $transaction->bank_name }}" data-account="{{ $transaction->account_no }}" data-rupees="{{ number_format((float) $transaction->rupees, 2) }}" data-note="{{ $transaction->note }}" data-preview="{{ route('customer.transactions.outgoing.preview', $transaction) }}" data-is-image="{{ in_array(\Illuminate\Support\Facades\Storage::disk('local')->mimeType($transaction->file_path), ['image/jpeg', 'image/png'], true) ? '1' : '0' }}">View details</button></td></tr>
        @empty<tr><td colspan="5" class="muted">No outgoing transactions are available.</td></tr>@endforelse
    </tbody></table></div><div class="card" style="margin-top:16px"><strong>Total outgoing amount:</strong> PKR {{ number_format((float) $amountTotal, 2) }}</div><div class="pagination">{{ $transactions->links() }}</div>
</main>
<dialog class="record-dialog" id="outgoing-dialog"><div class="record-dialog-head"><div><span class="eyebrow">Transaction details</span><h2 class="title" style="font-size:24px">Outgoing transaction</h2></div><button class="button secondary" type="button" data-close>Close</button></div><dl class="record-details"><dt>Date</dt><dd data-detail="date"></dd><dt>Time</dt><dd data-detail="time"></dd><dt>Name</dt><dd data-detail="name"></dd><dt>Bank name</dt><dd data-detail="bank"></dd><dt>Account no</dt><dd data-detail="account"></dd><dt>Amount (PKR)</dt><dd>PKR <span data-detail="rupees"></span></dd><dt>Note</dt><dd class="note-value" data-detail="note"></dd></dl><img class="transaction-image" id="outgoing-image" alt="Transaction image" hidden></dialog>
<script>
document.querySelectorAll('.record-trigger').forEach((button) => button.addEventListener('click', () => { const dialog = document.getElementById('outgoing-dialog'); ['date','time','name','bank','account','rupees','note'].forEach((key) => { dialog.querySelector(`[data-detail="${key}"]`).textContent = button.dataset[key]; }); const image=dialog.querySelector('#outgoing-image'); image.hidden=button.dataset.isImage !== '1'; image.src=image.hidden ? '' : button.dataset.preview; dialog.showModal(); }));
document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
</script>
@endsection




