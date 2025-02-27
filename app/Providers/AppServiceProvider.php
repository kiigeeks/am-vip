<?php

namespace App\Providers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('admin.includes.sidebar', function ($view) {
            $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office.id')->toArray();

            $pendingTransactions = Transaction::where('status_transaction', 'pending')
                ->whereHas('office', function ($query) use ($offices) {
                    $query->whereIn('id', $offices);
                })->count();

            $expiringTransactions = Transaction::where('status_transaction', 'success')
                ->whereHas('office', function ($query) use ($offices) {
                    $query->whereIn('id', $offices);
                })->whereDate('due_date', '<=', now())->count();

            $view->with([
                'pendingTransactions' => $pendingTransactions,
                'expiringTransactions' => $expiringTransactions
            ]);
        });
    }
}
