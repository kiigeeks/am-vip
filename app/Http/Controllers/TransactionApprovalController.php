<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionApprovalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);
        
        if ($user->role === 'admin' || $user->role === 'superadmin') {   
            $transactions = Transaction::where('status_transaction', 'pending')
                ->orderBy('created_at', 'desc')->get();
        } else {
            $transactions = Transaction::where('status_transaction', 'pending')
                ->whereHas('office', function ($query) use ($selectedOffice) {
                    $query->where('id', $selectedOffice);
                })->orderBy('created_at', 'desc')->get();
        }

        if ($request->ajax()) {
            return view('admin.pages.transaction.approval.partials.table', compact('transactions'))->render();
        }

        return view('admin.pages.transaction.approval.index', [
            'menu' => 'Transactions Approval',
            'transactions' => $transactions,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }

    public function show($hash)
    {   
        $id = decode_id($hash);
        if (!$id) abort(404);

        $transaction = Transaction::where('id', $id)->first();
        $detailTransactions = DetailTransaction::class::where('transaction_id', $transaction->id)->get();
        return view('admin.pages.transaction.approval.detail', ['menu' => 'Detail Transaction', 'transaction' => $transaction, 'detailTransactions' => $detailTransactions]);
    }

    public function accept($id)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::where('id', $id)->first();

            $detailTransactions = DetailTransaction::where('transaction_id', $id)->get();

            $productIds = $detailTransactions->pluck('product_id')->toArray();

            if($transaction->due_date != null && $transaction->due_date < now()->subDay()) {
                return back()->with('error', 'Transaksi tidak dapat di-accept karena sudah melebihi batas waktu.');
            }

            if($transaction->status == 'damaged' || $transaction->status == 'sold') {
                $is_active = false;
            } else {
                $is_active = true;
            }

            //Update status semua product
            DB::table('products')
                ->whereIn('id', $productIds)
                ->update([
                    'status' => $transaction->status,
                    'is_active' => $is_active,
                    'updated_at' => now()
                ]);

            $pendingTransactions = Transaction::where('status_transaction', 'pending')
                ->whereHas('detail_transactions', function ($query) use ($productIds) {
                    $query->whereIn('product_id', $productIds);
                })
                ->get();
            
            //Cancel transaksi lain
            foreach ($pendingTransactions as $pendingTransaction) {
                $pendingTransaction->update([
                    'status_transaction' => 'canceled',
                    'approve_id' => Auth::user()->id,
                    'updated_at' => now()
                ]);
            }

            DB::table('transactions')->where('id', $id)->update([
                'status_transaction' => 'success',
                'approve_id' => Auth::user()->id,
                'updated_at' => now()
            ]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat meng-accept transaksi.');
        }

        return redirect(route('transaction_approval.index'))->with('success', 'Transaksi berhasil di-accept dan transaksi lain yang berisi produk yang sama telah dibatalkan.');
    }

    public function reject($id)
    {
        $result = DB::table('transactions')->where('id', $id)->update(
            [
                'status_transaction' => 'canceled',
                'approve_id' => Auth::user()->id,
                'updated_at' => now()
            ]
        );

        if($result) {
            return redirect(route('transaction_approval.index'))->with('success', 'Transaksi berhasil di-reject.');
        } else {
            return back()->with('error', 'Terjadi kesalahan saat meng-reject transaksi.');
        }
    }
}
