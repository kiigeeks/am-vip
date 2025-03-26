<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\PDF;
use Carbon\Carbon;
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
                $query->whereIn('status', ['available', 'borrowed', 'maintenance', 'in_use']);
            } elseif ($request->status === 'unavailable') {
                $query->whereIn('status', ['damaged', 'sold']);
            }
        }

        $products = $query->get();

        if ($request->office === 'all') {
            $office = 'All Offices';
        } else {
            $office = Auth::user()->user_offices()->where('office_id', $request->office)->first()->office->name;
        }

        if ($request->status === 'all') {
            $status = 'All Status';
        } else {
            $status = $request->status;
        }

        if ($request->type === 'all') {
            $type = 'All Types';
        } else {
            $type = $request->type;
        }

        $html = view('admin.pages.reports.products', [
            'products' => $products,
            'office' => $office,
            'type' => $type,
            'status' => $status
        ])->render();

        $pdfPath = storage_path('app/public/Product_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf');

        Browsershot::html($html)
            ->showBackground()
            ->setOption('landscape', true)
            ->setOption('scale', 0.8)
            ->savePdf($pdfPath);

        return response()->download($pdfPath)->deleteFileAfterSend();
    }

    public function generateTransactionReport(Request $request)
    {
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $now = now();

        if ($startDate->gt($endDate)) {
            return response()->json(['error' => 'Start date cannot be after the end date.'], 400);
        }

        if ($startDate->gt($now)) {
            return response()->json(['error' => 'Start date cannot be in the future.'], 400);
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

        if ($request->office === 'all') {
            $office = 'All Offices';
        } else {
            $office = Auth::user()->user_offices()->where('office_id', $request->office)->first()->office->name;
        }

        if ($request->status === 'all') {
            $status = 'All Status';
        } else {
            $status = $request->status;
        }

        $html = view('admin.pages.reports.transactions', [
            'transactions' => $transactions,
            'status' => $status,
            'office' => $office,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ])->render();

        $pdfPath = storage_path('app/public/Transactions_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf');

        Browsershot::html($html)
            ->showBackground()
            ->setOption('landscape', true)
            ->setOption('scale', 0.8)
            ->savePdf($pdfPath);

        return response()->download($pdfPath)->deleteFileAfterSend();
    }
}
