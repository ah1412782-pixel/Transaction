<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BankBalance;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboard.admin', [
            'customerCount' => User::where('role', 0)->count(),
            'adminCount' => User::where('role', 1)->count(),
            'customers' => User::where('role', 0)->latest()->take(8)->get(),
            'bankBalance' => BankBalance::find(1)?->balance,
        ]);
    }

    public function customer()
    {
        return view('dashboard.customer', [
            'bankBalance' => BankBalance::find(1)?->balance,
        ]);
    }

    public function customerOutgoingTransactions()
    {
        return view('customer.transactions.outgoing', [
            'transactions' => \App\Models\OutgoingTransaction::latest('transaction_date')->latest('transaction_time')->paginate(10),
            'amountTotal' => \App\Models\OutgoingTransaction::sum('rupees'),
        ]);
    }

    public function customerIncomingTransactions()
    {
        return view('customer.transactions.incoming', [
            'transactions' => \App\Models\IncomingTransaction::latest('transaction_datetime')->paginate(10),
            'amountTotal' => \App\Models\IncomingTransaction::sum('estimated_amount_received'),
        ]);
    }
}
