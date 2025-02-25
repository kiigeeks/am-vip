<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Product;
use App\Models\Transaction;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $products = Product::where('status', 'available')
            ->where('is_active', true)
            ->whereHas('office', function ($query) use ($selectedOffice) {
                $query->where('id', $selectedOffice);
            })->get();

        if ($request->ajax()) {
            return view('admin.pages.transaction.partials.table', compact('products'))->render();
        }

        return view('admin.pages.transaction.index', [
            'menu' => 'Transaction',
            'products' => $products,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function history()
    {
        // $transaction = Transaction::where('user_id', Auth::user()->id)->get();
        $transaction = Product::all();
        return view('admin.pages.transaction_history.index', [
            'menu' => 'Transaction History',
            'products' => $transaction
        ]);
    }
    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $office = Office::where('id', $request->office_id)->first();

        $initial = null;
        if($request->status == 'maintenance') {
            $initial = 'MTC';
        } else if ($request->status == 'borrowed') {
            $initial = 'BRW';
        } else if ($request->status == 'sold') {
            $initial = 'SLD';
        } else if ($request->status == 'damaged') {
            $initial = 'DMG';
        }

        $transaction = Transaction::count();

        $code = $office->code . '-' . $initial . '-' . now() -> format('Y') . '-' . now() -> format('m') . '-' . str_pad($transaction + 1, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {
            $transaction = Transaction::create([
                'code' => $code,
                'status' => $request->status,
                'user_id' => Auth::id(),
                'office_id' => $request->office_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            foreach($request->products as $product) {
                DB::table('detail_transactions')->insert([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product['id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Transaction created successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to create transaction.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }

    public function approvalIndex(Request $request) {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $transactions = Transaction::where('status_transaction', 'pending')
            ->whereHas('office', function ($query) use ($selectedOffice) {
                $query->where('id', $selectedOffice);
            })->get();

        if ($request->ajax()) {
            return view('admin.pages.transaction.approval.partials.table', compact('transactions'))->render();
        }

        return view('admin.pages.transaction.approval.index', [
            'menu' => 'Transaction Approval',
            'transactions' => $transactions,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }
}
