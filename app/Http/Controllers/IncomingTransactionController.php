<?php

namespace App\Http\Controllers;

use App\Models\IncomingTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class IncomingTransactionController extends Controller
{
    public function index()
    {
        return view('transactions.incoming-index', [
            'transactions' => IncomingTransaction::with('user')->latest('transaction_datetime')->paginate(10),
            'amountTotal' => IncomingTransaction::sum('estimated_amount_received'),
        ]);
    }

    public function create()
    {
        return view('transactions.incoming-create');
    }

    public function edit(IncomingTransaction $transaction)
    {
        return view('transactions.incoming-edit', ['transaction' => $transaction]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'string', 'max:100', 'unique:incoming_transactions,transaction_id'],
            'withdrawal_amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'service_fee' => ['required', 'numeric', 'gte:0', 'max:9999999999.99'],
            'estimated_amount_received' => ['required', 'numeric', 'gte:0', 'max:9999999999.99'],
            'transaction_type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Pending,Processing,Completed,Failed'],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
            'transaction_datetime' => ['required', 'date_format:Y-m-d\\TH:i'],
            'note' => ['nullable', 'string', 'max:5000'],
        ]);

        $uploadedFile = $data['file'];
        $path = $uploadedFile->store('incoming-transactions', 'local');

        IncomingTransaction::create([
            ...collect($data)->except('file')->all(),
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'original_file_name' => $uploadedFile->getClientOriginalName(),
        ]);

        return redirect()->route('admin.incoming-transactions.index')->with('success', 'Incoming transaction saved successfully.');
    }

    public function update(Request $request, IncomingTransaction $transaction)
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'string', 'max:100', Rule::unique('incoming_transactions', 'transaction_id')->ignore($transaction->id)],
            'withdrawal_amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'service_fee' => ['required', 'numeric', 'gte:0', 'max:9999999999.99'],
            'estimated_amount_received' => ['required', 'numeric', 'gte:0', 'max:9999999999.99'],
            'transaction_type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Pending,Processing,Completed,Failed'],
            'transaction_datetime' => ['required', 'date_format:Y-m-d\\TH:i'],
            'note' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
        ]);

        $uploadedFile = $data['file'] ?? null;
        unset($data['file']);
        $oldPath = $transaction->file_path;

        if ($uploadedFile) {
            $data['file_path'] = $uploadedFile->store('incoming-transactions', 'local');
            $data['original_file_name'] = $uploadedFile->getClientOriginalName();
        }

        $transaction->update($data);

        if ($uploadedFile) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('admin.incoming-transactions.index')->with('success', 'Incoming transaction updated successfully.');
    }

    public function destroy(IncomingTransaction $transaction)
    {
        $path = $transaction->file_path;
        $transaction->delete();
        Storage::disk('local')->delete($path);

        return redirect()->route('admin.incoming-transactions.index')->with('success', 'Incoming transaction deleted successfully.');
    }

    public function download(IncomingTransaction $transaction)
    {
        return Storage::disk('local')->download($transaction->file_path, $transaction->original_file_name);
    }

    public function preview(IncomingTransaction $transaction)
    {
        $disk = Storage::disk('local');
        $mime = $disk->mimeType($transaction->file_path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 404);

        return $disk->response($transaction->file_path, $transaction->original_file_name, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    public function customerPreview(Request $request, IncomingTransaction $transaction)
    {
        return $this->preview($transaction);
    }
}
