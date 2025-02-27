<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UtilityController extends Controller
{
    public function pendingTransactionsCount()
    {
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office.id')->toArray();

        $pendingTransactions = Transaction::where('status_transaction', 'pending')
            ->whereHas('office', function ($query) use ($offices) {
                $query->whereIn('id', $offices);
            })->count();

        $expiringTransactions = Transaction::where('status_transaction', 'success')
            ->whereHas('office', function ($query) use ($offices) {
                $query->whereIn('id', $offices);
            })->whereDate('due_date', '<=', now())->count();

        return response()->json(['pendingTransactions' => $pendingTransactions, 'expiringTransactions' => $expiringTransactions]);
    }
}
