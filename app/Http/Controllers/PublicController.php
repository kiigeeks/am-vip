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
    public function index()
    {
        $user_office = Auth::user()->user_offices()->with('office')->get()->pluck('office.id');

        $offices = Office::count();

        $products = Product::with('office')
            ->whereIn('office_id', $user_office)
            ->count();

        $users = User::query();

        if (Auth::user()->role !== 'superadmin') {
            $users = $users->where('role', '!=', 'superadmin');

            if (Auth::user()->role === 'manager') {
                $users = $users->where(function ($query) use ($user_office) {
                    $query->whereHas('user_offices', function ($q) use ($user_office) {
                        $q->whereIn('office_id', $user_office);
                    })
                        ->orWhereDoesntHave('user_offices');
                });

                $users = $users->whereNotIn('role', ['admin', 'manager']);
                $users = $users->orWhere('id', '=', Auth::user()->id);
            }
        }

        $users = $users->count();

        $expiring_products = Product::with('office')
            ->join('specifications', 'products.id', '=', 'specifications.product_id')
            ->where('products.type', '=', 'software')
            ->whereIn('products.status', ['available', 'borrowed', 'in_use'])
            ->whereIn('products.office_id', $user_office)
            ->whereBetween('specifications.due_date', [Carbon::now()->subCentury(), Carbon::now()->addMonth()->endOfDay()])
            ->orderBy('specifications.due_date')
            ->select('products.*')
            ->get();

        $reminder_maintenance_products = Product::with('office')
            ->join('specifications', 'products.id', '=', 'specifications.product_id')
            ->where('products.type', '=', 'hardware')
            ->whereIn('products.status', ['available', 'borrowed', 'in_use'])
            ->whereIn('products.office_id', $user_office)
            ->whereBetween('specifications.due_date', [Carbon::now()->subCentury(), Carbon::now()->addWeeks(2)->endOfDay()])
            ->orderBy('specifications.due_date')
            ->select('products.*')
            ->get();

        $overdue_transactions = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'success')
            ->where('due_date', '<=', Carbon::now()->startOfDay())
            ->orderBy('due_date', 'asc')
            ->get();

        $transactions = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $transactions_not_yet_overdue = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'success')
            ->whereDate('due_date', '>', now())
            ->count();

        $transactions_due_today = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'success')
            ->whereDate('due_date', now())
            ->count();

        $transactions_overdue = Transaction::with('office')
            ->whereIn('office_id', $user_office)
            ->where('status_transaction', 'success')
            ->whereDate('due_date', '<', now())
            ->count();

        return view('admin.pages.index', [
            'menu' => 'Dashboard',
            'offices' => $offices,
            'products' => $products,
            'users' => $users,
            'transactions' => $transactions,
            'expiring_products' => $expiring_products,
            'reminder_maintenance_products' => $reminder_maintenance_products,
            'overdue_transactions' => $overdue_transactions,
            'transactions_not_yet_overdue' => $transactions_not_yet_overdue,
            'transactions_due_today' => $transactions_due_today,
            'transactions_overdue' => $transactions_overdue
        ]);
    }
}
