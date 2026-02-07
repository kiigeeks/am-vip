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

        if ($user->role === 'admin' || $user->role === 'superadmin') {
            $transactions = Transaction::orderBy('created_at', 'desc')->get();
        } else {
            $transactions = Transaction::whereHas('office', function ($query) use ($selectedOffice) {
                $query->where('id', $selectedOffice);
            })->orderBy('created_at', 'desc')->get();
        }

        if ($request->ajax()) {
            return view('admin.pages.transaction.hxistory.partials.table', compact('transactions'))->render();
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
        } else if ($request->status == 'in_use') {
            $initial = 'INU';
        } else if ($request->status == 'sold') {
            $initial = 'SLD';
        } else if ($request->status == 'damaged') {
            $initial = 'DMG';
        }

        $lastProduct = Transaction::where('code', 'LIKE', $office->code . '-' . $initial . '-' . now()->format('Y') . '-' . now()->format('m') . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(code, '-', -1) AS UNSIGNED) DESC")
            ->first();

        if ($lastProduct) {
            $lastCode = explode('-', $lastProduct->code);
            $lastNumber = intval(end($lastCode));
        } else {
            $lastNumber = 0;
        }

        $code = $office->code . '-' . $initial . '-' . now()->format('Y') . '-' . now()->format('m') . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'code' => $code,
            'status' => $request->status,
            'user_id' => Auth::id(),
            'office_id' => $request->office_id,
            'due_date' => $request->due_date,
            'note' => $request->note,
            'requested_by' => $request->requested_by,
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
                'note' => $request->product_notes[$productId] ?? null,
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
            'updated_at' => now(),
        ]);

        if ($product) {
            return redirect()->back()->with('success', 'Product updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to insert data');
        }
    }

    public function storeReturnedNote(Request $request)
    {
        $detailTransaction_id = $request->detail_transaction_id;
        $result = DetailTransaction::where('id', $detailTransaction_id)->update([
            'returned_note' => $request->returned_note,
            'updated_at' => now(),
        ]);

        if ($result) {
            return redirect()->back()->with('success', 'Product updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to insert data');
        }
    }

    public function confirmation(Request $request)
    {
        $productIds = json_decode($request->input('product_id'), true);
        $productIds = array_column($productIds, 'id');
        $officeId = $request->input('office_id');
        $status = $request->input('status');
        $due_date = $request->input('due_date');
        $note = $request->input('note');
        $requested_by = $request->input('requested_by');
        $products = Product::whereIn('id', $productIds)->get();
        return view(
            'admin.pages.transaction.order_confirmation',
            [
                'menu' => 'Order Confirmation',
                'products' => $products,
                'officeId' => $officeId,
                'status' => $status,
                'due_date' => $due_date,
                'note' => $note,
                'requested_by' => $requested_by,
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($hash)
    {   
        $id = decode_id($hash);
        if (!$id) abort(404);

        $transaction = Transaction::where('id', $id)->first();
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
}
