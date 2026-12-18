<?php

namespace App\Http\Controllers;

use App\Models\BankBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankBalanceController extends Controller
{
    public function edit()
    {
        return view('bank-balance.edit', [
            'balance' => BankBalance::find(1)?->balance,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ]);

        $now = now();
        DB::table('bank_balances')->insertOrIgnore([
            'id' => 1,
            'balance' => 0,
            'updated_by' => $request->user()->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('bank_balances')->where('id', 1)->increment('balance', $data['amount'], [
            'updated_by' => $request->user()->id,
            'updated_at' => $now,
        ]);

        return redirect()->route('admin.bank-balance.edit')->with('success', 'Bank balance amount added successfully.');
    }
}
