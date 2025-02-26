<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaction;
use App\Models\Office;
use App\Models\Product;
use App\Models\Transaction;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\ImageManager;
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
            'menu' => 'Transactions',
            'products' => $products,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $transactions = Transaction::whereHas('office', function ($query) use ($selectedOffice) {
            $query->where('id', $selectedOffice);
        })->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return view('admin.pages.transaction.history.partials.table', compact('transactions'))->render();
        }

        return view('admin.pages.transaction.history.index', [
            'menu' => 'Transactions History',
            'transactions' => $transactions,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }
    public function create()
    {
        //
    }

    public function store(Request $request)
    {

        $photos = $request->file('photos');
        $office = Office::where('id', $request->office_id)->first();
        $initial = null;

        if ($request->status == 'maintenance') {
            $initial = 'MTC';
        } else if ($request->status == 'borrowed') {
            $initial = 'BRW';
        } else if ($request->status == 'sold') {
            $initial = 'SLD';
        } else if ($request->status == 'damaged') {
            $initial = 'DMG';
        }

        $transactionCount = Transaction::where('office_id', $request->office_id)->count();
        $code = $office->code . '-' . $initial . '-' . now()->format('Y') . '-' . now()->format('m') . '-' . str_pad($transactionCount + 1, 4, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'code' => $code,
            'status' => $request->status,
            'user_id' => Auth::id(),
            'office_id' => $request->office_id,
            'due_date' => $request->due_date,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($photos as $productId => $photo) {
            $manager = new ImageManager(new Driver());

            $image = $manager->read($photo);
            $encodedImage = $image->encodeByMediaType('image/jpeg', progressive: true, quality: 60);
            $filename = 'transactions/' . uniqid() . '.jpg';

            Storage::disk('public')->put($filename, $encodedImage);

            $photoPath = $filename;

            DB::table('detail_transactions')->insert([
                'transaction_id' => $transaction->id,
                'product_id' => $productId,
                'photo' => $photoPath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Transaction saved successfully');
    }



    public function storeReturnedPhoto(Request $request)
    {
        $user_id = Auth::user()->id;
        $detailTransaction_id = $request->detail_transaction_id;
        $photo = $request->file('returned_photo');
        $manager = new ImageManager(new Driver());
        $image = $manager->read($photo);
        $encodedImage = $image->encodeByMediaType('image/jpeg', progressive: true, quality: 60);
        $filename = 'transactions/' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $encodedImage);
        $photoPath = $filename;

        $product = DetailTransaction::where('id', $detailTransaction_id)->update([
            'photo_returned' => $photoPath,
            'user_returned_id' => $user_id,
            'returned_date' => now(),
        ]);

        if ($product) {
            return redirect()->back()->with('success', 'Product updated successfully');
        } else {
            throw new \Exception('Failed to insert data');
        }
    }

    public function confirmation(Request $request)
    {
        $productIds = $request->input('product_id', []);
        $officeId = $request->input('office_id');
        $status = $request->input('status');
        $due_date = $request->input('due_date');
        $products = Product::whereIn('id', $productIds)->get();
        return view(
            'admin.pages.transaction.order_confirmation',
            [
                'menu' => 'Order Confirmation',
                'products' => $products,
                'officeId' => $officeId,
                'status' => $status,
                'due_date' => $due_date
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $detailTransactions = DetailTransaction::class::where('transaction_id', $transaction->id)->get();
        return view(
            'admin.pages.transaction.detail',
            [
                'menu' => 'Detail Transaction',
                'transaction' => $transaction,
                'detailTransactions' => $detailTransactions
            ]
        );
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

    public function approvalIndex(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $transactions = Transaction::where('status_transaction', 'pending')
            ->whereHas('office', function ($query) use ($selectedOffice) {
                $query->where('id', $selectedOffice);
            })->orderBy('created_at', 'desc')->get();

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

    public function inProgressIndex(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $transactions = Transaction::where('returned_date', null)
            ->whereIn('status', ['maintenance', 'borrowed'])
            ->where('status_transaction', 'success')
            ->whereHas('office', function ($query) use ($selectedOffice) {
                $query->where('id', $selectedOffice);
            })->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return view('admin.pages.transaction.inprogress.partials.table', compact('transactions'))->render();
        }

        return view('admin.pages.transaction.inprogress.index', [
            'menu' => 'Transactions In-Progress',
            'transactions' => $transactions,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
        ]);
    }
}
