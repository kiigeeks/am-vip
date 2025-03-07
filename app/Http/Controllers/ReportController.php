<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Browsershot\Browsershot;

class ReportController extends Controller
{
    public function index()
    {
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office');

        return view('admin.pages.reports.index', [
            'menu' => 'Reports',
            'offices' => $offices
        ]);
    }

    public function generateProductReport(Request $request)
    {
        $query = Product::query();

        if ($request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->office === 'all') {
            $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office.id')->toArray();
            $query->whereIn('office_id', $offices);
        } else {
            $query->where('office_id', $request->office);
        }

        if ($request->status !== 'all') {
            if ($request->status === 'available') {
                $query->whereIn('status', ['available', 'borrowed', 'maintenance']);
            } elseif ($request->status === 'unavailable') {
                $query->whereIn('status', ['damaged', 'sold']);
            }
        }

        $products = $query->get();

        $html = view('admin.pages.reports.products', ['products' => $products])->render();

        $pdfPath = storage_path('app/public/Product_Report_'.now()->format('Y-m-d_H-i-s').'.pdf');

        Browsershot::html($html)
            ->showBackground()
            ->setOption('landscape', true)
            ->setOption('scale', 0.8)
            ->savePdf($pdfPath);

        return response()->download($pdfPath)->deleteFileAfterSend();
    }

    public function generateTransactionReport(Request $request)
    {
        if ($request->start_date > $request->end_date || $request->start_date > now()) {
            return redirect()->back()->with('error', 'Pastikan tanggal yang dipilih sudah sesuai');
        }

        $query = Transaction::query();

        $query->whereIn('status_transaction', ['success', 'returned']);

        if ($request->office === 'all') {
            $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office.id')->toArray();
            $query->whereIn('office_id', $offices);
        } else {
            $query->where('office_id', $request->office);
        }

        if ($request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->with('detail_transactions')->get();

        $html = view('admin.pages.reports.transactions', ['transactions' => $transactions])->render();

        $pdfPath = storage_path('app/public/Transactions_Report_'.now()->format('Y-m-d_H-i-s').'.pdf');

        Browsershot::html($html)
            ->showBackground()
            ->setOption('landscape', true)
            ->setOption('scale', 0.8)
            ->savePdf($pdfPath);

        return response()->download($pdfPath)->deleteFileAfterSend();
    }
}
