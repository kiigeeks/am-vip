<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Transaction;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionInUseController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        if ($user->role === 'admin' || $user->role === 'superadmin') {
            $transactions = Transaction::where('returned_date', null)
                ->where('status', 'in_use')
                ->where('status_transaction', 'success')
                ->orderBy('created_at', 'desc')->get();
        } else {
            $transactions = Transaction::where('returned_date', null)
                ->where('status', 'in_use')
                ->where('status_transaction', 'success')
                ->whereHas('office', function ($query) use ($selectedOffice) {
                    $query->where('id', $selectedOffice);
                })->orderBy('created_at', 'desc')->get();
        }

        if ($request->ajax()) {
            return view('admin.pages.transaction.inuse.partials.table', compact('transactions'))->render();
        }

        return view('admin.pages.transaction.inuse.index', [
            'menu' => 'Products In Use',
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
        return view('admin.pages.transaction.inuse.detail', ['menu' => 'Detail Transaction', 'transaction' => $transaction, 'detailTransactions' => $detailTransactions]);
    }

    public function finish($id)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::where('id', $id)->first();

            $detailTransactions = DetailTransaction::where('transaction_id', $transaction->id)->get();

            foreach ($detailTransactions as $detailTransaction) {
                if($detailTransaction->user_returned_id == null){
                    return redirect()->back()->with('error', 'Ada product yang belum dikembalikan.');
                }
            }

            $productIds = $detailTransactions->pluck('product_id')->toArray();

            //Update status semua product
            DB::table('products')
                ->whereIn('id', $productIds)
                ->update([
                    'status' => 'available',
                    'updated_at' => now()
                ]);

            DB::table('detail_transactions')
                ->where('transaction_id', $transaction->id)
                ->update([
                    'is_return' => true,
                    'updated_at' => now()
                ]);

            DB::table('transactions')->where('id', $id)->update([
                'status_transaction' => 'returned',
                'returned_date' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect(route('transaction_in_use.index'))->with('success', 'Transaksi berhasil diselesaikan.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Transaksi gagal diselesaikan.');
        }
    }
}
