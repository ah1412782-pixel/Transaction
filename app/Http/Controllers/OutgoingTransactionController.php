<?php

namespace App\Http\Controllers;

use App\Models\OutgoingTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OutgoingTransactionController extends Controller
{
    public function index()
    {
        return view('transactions.index', [
            'transactions' => OutgoingTransaction::with('user')->latest('transaction_date')->latest('transaction_time')->paginate(10),
            'amountTotal' => OutgoingTransaction::sum('rupees'),
        ]);
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function edit(OutgoingTransaction $transaction)
    {
        return view('transactions.edit', ['transaction' => $transaction]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['required', 'date_format:H:i'],
            'bank_name' => ['required', 'string', 'max:150'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'account_no' => ['required', 'string', 'max:64'],
            'rupees' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'note' => ['nullable', 'string', 'max:5000'],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ]);

        $uploadedFile = $data['file'];
        $path = $uploadedFile->store('outgoing-transactions', 'local');

        OutgoingTransaction::create([
            ...collect($data)->except('file')->all(),
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'original_file_name' => $uploadedFile->getClientOriginalName(),
        ]);

        return redirect()->route('admin.transactions.index')->with('success', 'Outgoing transaction saved successfully.');
    }

    public function update(Request $request, OutgoingTransaction $transaction)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['required', 'date_format:H:i'],
            'bank_name' => ['required', 'string', 'max:150'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'account_no' => ['required', 'string', 'max:64'],
            'rupees' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'note' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ]);

        $uploadedFile = $data['file'] ?? null;
        unset($data['file']);
        $oldPath = $transaction->file_path;

        if ($uploadedFile) {
            $data['file_path'] = $uploadedFile->store('outgoing-transactions', 'local');
            $data['original_file_name'] = $uploadedFile->getClientOriginalName();
        }

        $transaction->update($data);

        if ($uploadedFile) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('admin.transactions.index')->with('success', 'Outgoing transaction updated successfully.');
    }

    public function destroy(OutgoingTransaction $transaction)
    {
        $path = $transaction->file_path;
        $transaction->delete();
        Storage::disk('local')->delete($path);

        return redirect()->route('admin.transactions.index')->with('success', 'Outgoing transaction deleted successfully.');
    }

    public function download(OutgoingTransaction $transaction)
    {
        return Storage::disk('local')->download($transaction->file_path, $transaction->original_file_name);
    }

    public function preview(OutgoingTransaction $transaction)
    {
        $disk = Storage::disk('local');
        $mime = $disk->mimeType($transaction->file_path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 404);

        return $disk->response($transaction->file_path, $transaction->original_file_name, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    public function customerPreview(Request $request, OutgoingTransaction $transaction)
    {
        return $this->preview($transaction);
    }
}
