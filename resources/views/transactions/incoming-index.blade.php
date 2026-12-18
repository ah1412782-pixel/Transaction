@extends('layouts.admin')
@section('title', 'Incoming transactions')
@section('content')
<main class="page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap"><div><span class="eyebrow">Administration · Transactions</span><h1 class="title">Incoming transactions</h1><p class="muted">Select a transaction to see all saved details.</p></div><a class="button" href="{{ route('admin.incoming-transactions.create') }}">+ Add transaction</a></div>
    @if(session('success'))<div class="card" style="color:#126b50;margin-top:20px">{{ session('success') }}</div>@endif
    <div class="table-wrap"><table><thead><tr><th>Date and time</th><th>Withdrawal (USD)</th><th>Status</th><th>Details</th><th>Actions</th></tr></thead><tbody>
        @forelse($transactions as $transaction)
            <tr><td>{{ $transaction->transaction_datetime->format('M j, Y g:i A') }}</td><td>USD {{ number_format((float) $transaction->withdrawal_amount, 2) }}</td><td><span class="badge">{{ $transaction->status }}</span></td><td><button type="button" class="button secondary record-trigger" data-id="{{ $transaction->transaction_id }}" data-withdrawal="{{ number_format((float) $transaction->withdrawal_amount, 2) }}" data-fee="{{ number_format((float) $transaction->service_fee, 2) }}" data-estimated="{{ number_format((float) $transaction->estimated_amount_received, 2) }}" data-type="{{ $transaction->transaction_type }}" data-status="{{ $transaction->status }}" data-date="{{ $transaction->transaction_datetime->format('M j, Y') }}" data-time="{{ $transaction->transaction_datetime->format('g:i A') }}" data-added-by="{{ $transaction->user->name }}" data-note="{{ $transaction->note }}" data-preview="{{ route('admin.incoming-transactions.preview', $transaction) }}" data-is-image="{{ in_array(\Illuminate\Support\Facades\Storage::disk('local')->mimeType($transaction->file_path), ['image/jpeg', 'image/png'], true) ? '1' : '0' }}">View details</button></td><td><div class="table-actions"><a class="button secondary" href="{{ route('admin.incoming-transactions.edit', $transaction) }}">Edit</a><form method="POST" action="{{ route('admin.incoming-transactions.destroy', $transaction) }}" onsubmit="return confirm('Delete this incoming transaction?')">@csrf @method('DELETE')<button class="button danger" type="submit">Delete</button></form></div></td></tr>
        @empty<tr><td colspan="5" class="muted">No incoming transactions have been added yet.</td></tr>@endforelse
    </tbody></table></div><div class="card" style="margin-top:16px"><strong>Total estimated amount received:</strong> USD {{ number_format((float) $amountTotal, 2) }}</div><div class="pagination">{{ $transactions->links() }}</div>
</main>
<dialog class="record-dialog" id="incoming-dialog"><div class="record-dialog-head"><div><span class="eyebrow">Transaction details</span><h2 class="title" style="font-size:24px">Incoming transaction</h2></div><button class="button secondary" type="button" data-close-dialog>Close</button></div><dl class="record-details"><dt>Transaction ID</dt><dd data-detail="id"></dd><dt>Withdrawal amount (USD)</dt><dd>USD <span data-detail="withdrawal"></span></dd><dt>Service fee (USD)</dt><dd>USD <span data-detail="fee"></span></dd><dt>Estimated amount received (USD)</dt><dd>USD <span data-detail="estimated"></span></dd><dt>Transaction type</dt><dd data-detail="type"></dd><dt>Status</dt><dd data-detail="status"></dd><dt>Date</dt><dd data-detail="date"></dd><dt>Time</dt><dd data-detail="time"></dd><dt>Added by</dt><dd data-detail="added-by"></dd><dt>Note</dt><dd class="note-value" data-detail="note"></dd></dl><img class="transaction-image" id="incoming-image" alt="Transaction image" hidden></dialog>
<script>
document.querySelectorAll('.record-trigger').forEach((button) => button.addEventListener('click', () => {
    const dialog = document.getElementById('incoming-dialog');
    const details = {id: button.dataset.id, withdrawal: button.dataset.withdrawal, fee: button.dataset.fee, estimated: button.dataset.estimated, type: button.dataset.type, status: button.dataset.status, date: button.dataset.date, time: button.dataset.time, 'added-by': button.dataset.addedBy, note: button.dataset.note};
    Object.entries(details).forEach(([field, value]) => { dialog.querySelector(`[data-detail="${field}"]`).textContent = value; });
    const image = dialog.querySelector('#incoming-image');
    image.hidden = button.dataset.isImage !== '1'; image.src = image.hidden ? '' : button.dataset.preview;
    dialog.showModal();
}));
document.querySelectorAll('[data-close-dialog]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
</script>
@endsection





