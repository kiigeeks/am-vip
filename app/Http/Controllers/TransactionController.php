<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::where('status', 'available')->where('is_active', true)->get();
        return view('admin.pages.transaction.index', [
            'menu' => 'Transaction',
            'products' => $products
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
}
