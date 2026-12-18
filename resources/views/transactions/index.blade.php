@extends('layouts.admin')
@section('title', 'Outgoing transactions')
@section('content')
<main class="page">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap"><div><span class="eyebrow">Administration · Transactions</span><h1 class="title">Outgoing transactions</h1><p class="muted">Select a transaction to see all saved details.</p></div><a class="button" href="{{ route('admin.transactions.create') }}">+ Add transaction</a></div>
    @if(session('success'))<div class="card" style="color:#126b50;margin-top:20px">{{ session('success') }}</div>@endif
    <div class="table-wrap"><table><thead><tr><th>Date &amp; time</th><th>Name</th><th>Bank</th><th>Amount (PKR)</th><th>Details</th><th>Actions</th></tr></thead><tbody>
        @forelse($transactions as $transaction)
            <tr><td>{{ $transaction->transaction_date->format('M j, Y') }}<br><span class="muted">{{ substr($transaction->transaction_time, 0, 5) }}</span></td><td>{{ $transaction->recipient_name }}</td><td>{{ $transaction->bank_name }}</td><td>PKR {{ number_format((float) $transaction->rupees, 2) }}</td><td><button type="button" class="button secondary record-trigger" data-date="{{ $transaction->transaction_date->format('M j, Y') }}" data-time="{{ substr($transaction->transaction_time, 0, 5) }}" data-name="{{ $transaction->recipient_name }}" data-bank="{{ $transaction->bank_name }}" data-account="{{ $transaction->account_no }}" data-rupees="{{ number_format((float) $transaction->rupees, 2) }}" data-added-by="{{ $transaction->user->name }}" data-note="{{ $transaction->note }}" data-preview="{{ route('admin.transactions.preview', $transaction) }}" data-is-image="{{ in_array(\Illuminate\Support\Facades\Storage::disk('local')->mimeType($transaction->file_path), ['image/jpeg', 'image/png'], true) ? '1' : '0' }}">View details</button></td><td><div class="table-actions"><a class="button secondary" href="{{ route('admin.transactions.edit', $transaction) }}">Edit</a><form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" onsubmit="return confirm('Delete this outgoing transaction?')">@csrf @method('DELETE')<button class="button danger" type="submit">Delete</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="muted">No outgoing transactions have been added yet.</td></tr>@endforelse
    </tbody></table></div><div class="card" style="margin-top:16px"><strong>Total outgoing amount:</strong> PKR {{ number_format((float) $amountTotal, 2) }}</div><div class="pagination">{{ $transactions->links() }}</div>
</main>
<dialog class="record-dialog" id="outgoing-dialog"><div class="record-dialog-head"><div><span class="eyebrow">Transaction details</span><h2 class="title" style="font-size:24px">Outgoing transaction</h2></div><button class="button secondary" type="button" data-close-dialog>Close</button></div><dl class="record-details"><dt>Date</dt><dd data-detail="date"></dd><dt>Time</dt><dd data-detail="time"></dd><dt>Name</dt><dd data-detail="name"></dd><dt>Bank name</dt><dd data-detail="bank"></dd><dt>Account no</dt><dd data-detail="account"></dd><dt>Amount (PKR)</dt><dd>PKR <span data-detail="rupees"></span></dd><dt>Added by</dt><dd data-detail="added-by"></dd><dt>Note</dt><dd class="note-value" data-detail="note"></dd></dl><img class="transaction-image" id="outgoing-image" alt="Transaction image" hidden></dialog>
<script>
document.querySelectorAll('.record-trigger').forEach((button) => button.addEventListener('click', () => {
    const dialog = document.getElementById('outgoing-dialog');
    const details = {date: button.dataset.date, time: button.dataset.time, name: button.dataset.name, bank: button.dataset.bank, account: button.dataset.account, rupees: button.dataset.rupees, 'added-by': button.dataset.addedBy, note: button.dataset.note};
    Object.entries(details).forEach(([field, value]) => { dialog.querySelector(`[data-detail="${field}"]`).textContent = value; });
    const image = dialog.querySelector('#outgoing-image');
    image.hidden = button.dataset.isImage !== '1'; image.src = image.hidden ? '' : button.dataset.preview;
    dialog.showModal();
}));
document.querySelectorAll('[data-close-dialog]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
</script>
@endsection







