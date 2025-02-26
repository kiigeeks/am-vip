<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Product;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index(){
        $user_office = Auth::user()->user_offices()->with('office')->get()->pluck('office.id');

        $offices = Auth::user()->user_offices()->count();
        $products = Product::with('office')
            ->whereIn('office_id', $user_office)
            ->count();
        $users = User::with('user_offices')
            ->whereHas('user_offices', function ($query) use ($user_office) {
                $query->whereIn('office_id', $user_office);
            })
            ->count();

        $expiring_products = Product::with('office')
            ->join('specifications', 'products.id', '=', 'specifications.product_id') 
            ->whereIn('products.office_id', $user_office)
            ->whereBetween('specifications.due_date', [Carbon::now(), Carbon::now()->addMonth()])
            ->orderBy('specifications.due_date') 
            ->select('products.*') 
            ->get();
    
        $transactions = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.pages.index', [
            'menu' => 'Dashboard',
            'offices' => $offices,
            'products' => $products,
            'users' => $users,
            'transactions' => $transactions,
            'expiring_products' => $expiring_products
        ]);
    }
}
