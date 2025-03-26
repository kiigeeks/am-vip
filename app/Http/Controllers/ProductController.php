<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Product;
use App\Models\ProductCategory;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductController extends Controller
{
    public function index()
    {
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office.id');
        $products = Product::with('office')->whereIn('office_id', $offices)->get();

        return view(
            'admin.pages.products.index',
            [
                'menu' => 'Products',
                'products' => $products
            ]
        );
    }

    public function show($hash)
    {
        $id = decode_id($hash);
        if (!$id) abort(404);

        $product = Product::findOrFail($id);
        
        $qr = QrCode::format('svg')->size(1500)->generate(env('APP_URL') . 'products/public-detail/' . $product->code);

        $categories = ProductCategory::all();
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office');

        if ($product->status == 'borrowed' || $product->status == 'maintenance' || $product->status == 'in_use') {
            $latest_detail_transaction = DB::table('detail_transactions')
                ->where('product_id', $product->id)
                ->orderBy('created_at', 'desc')
                ->limit(1);
            $latest_transaction = DB::table('transactions')
                ->where('id', $latest_detail_transaction->value('transaction_id'))
                ->first();
            $current_user = $latest_transaction->requested_by;
        }

        $transactions = $product->detail_transactions()
            ->with(['transaction.approve', 'transaction.user'])
            ->join('transactions', 'detail_transactions.transaction_id', '=', 'transactions.id')
            ->whereIn('transactions.status_transaction', ['returned', 'success'])
            ->orderByDesc('transactions.created_at') 
            ->get()
            ->map(function ($detail) {
                return [
                    'status' => $detail->transaction->status,
                    'approved_by' => $detail->transaction->approve->fullname ?? 'Unknown',
                    'handled_by' => $detail->transaction->user->fullname ?? '-',
                    'requested_by' => $detail->transaction->requested_by ?? '-',
                    'returned_note' => $detail->returned_note,
                    'created_at' => $detail->transaction->created_at,
                ];
            });

        return view('admin.pages.products.detail', [
            'menu' => 'Detail Product',
            'product' => $product,
            'qr' => $qr,
            'categories' => $categories,
            'offices' => $offices,
            'transactions' => $transactions,
            'current_user' => $current_user ?? 'Unknown'
        ]);
    }

    public function printQr(Request $request)
    {
        $productCodes = explode(",", $request->query('products'));
        $products = Product::whereIn('code', $productCodes)->get();

        return view('admin.pages.products.print_qr', compact('products'));
    }

    public function publicDetail($code)
    {
        $product = Product::where('code', $code)->first();

        $categories = ProductCategory::all();
        $offices = Office::all();

        $transactions = $product->detail_transactions()
            ->with(['transaction.approve', 'transaction.user'])
            ->join('transactions', 'detail_transactions.transaction_id', '=', 'transactions.id')
            ->whereIn('transactions.status_transaction', ['returned', 'success'])
            ->orderByDesc('transactions.created_at') 
            ->get()
            ->map(function ($detail) {
                return [
                    'status' => $detail->transaction->status,
                    'approved_by' => $detail->transaction->approve->fullname ?? 'Unknown',
                    'handled_by' => $detail->transaction->user->fullname ?? '-',
                    'requested_by' => $detail->transaction->requested_by ?? '-',
                    'returned_note' => $detail->returned_note,
                    'created_at' => $detail->transaction->created_at,
                ];
            });

        return view('public.pages.index', [
            'product' => $product,
            'transactions' => $transactions,
            'offices' => $offices,
            'categories' => $categories
        ]);
    }

    public function create()
    {
        $categories = ProductCategory::all();
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office');
        return view('admin.pages.products.create', [
            'menu' => 'Create Product',
            'categories' => $categories,
            'offices' => $offices
        ]);

    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'photo' => 'image|file',
            'category_id' =>'required',
            'office_id' =>'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (($request->status == 'sold' || $request->status == 'damaged') && $request->is_active == true) {
            return redirect()->back()->with('error', 'Product cannot be active if it is sold or damaged');
        }

        $office = Office::where('id', $request->office_id)->first();
        $category = ProductCategory::where('id', $request->category_id)->first();

        $lastProduct = Product::where('code', 'LIKE', $office->code . '-%-' . now()->format('y') . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(code, '-', -1) AS UNSIGNED) DESC")
            ->first();

        if ($lastProduct) {
            $lastCode = explode('-', $lastProduct->code);
            $lastNumber = intval(end($lastCode));
        } else {
            $lastNumber = 0;
        }

        $code = $office->code . '-' . $category->code . '-' . now()->format('y') . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {
            if ($request->file('photo')) {
                $validateData = $request->file('photo')->store('products');
            } else {
                $validateData = null;
            }

            $product = Product::create([
                'name' => $request->name,
                'code' => $code,
                'photo' => $validateData,
                'category_id' => $request->category_id,
                'office_id' => $request->office_id,
                'type' => $request->product_type,
                'status' => 'available',
                'description' => $request->description,
                'is_active' => $request->is_active ?? false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('specifications')->insert([
                'merk' => $request->merk,
                'type' => $request->type,
                'model' => $request->model,
                'serial_number' => $request->serial_number,
                'price' => $request->price,
                'due_date' => $request->due_date,
                'purchase_date' => $request->purchase_date,
                'warranty_date' => $request->warranty_date,
                'supplier_notes' => $request->supplier_notes,
                'product_id' => $product->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            if ($product) {
                return redirect()->route('products.index')->with('success', 'Product created successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create product' . $e->getMessage());
        }
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'photo' => 'image|file'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (($request->status == 'sold' || $request->status == 'damaged') && $request->is_active == true) {
            return redirect()->back()->with('error', 'Product cannot be active if it is sold or damaged');
        }

        DB::beginTransaction();

        try {
            if ($request->file('photo')) {
                $validateData['photo'] = $request->file('photo')->store('products');
            } else {
                $validateData['photo'] = $product->photo;
            }

            $code = $product->code;

            //Update Code
            if ($product->office_id != $request->office_id || $product->category_id != $request->category_id) {
                $office = Office::where('id', $request->office_id)->first();
                $category = ProductCategory::where('id', $request->category_id)->first();

                $lastProduct = Product::where('code', 'LIKE', $office->code . '-' . $category->code . '-' . now()->format('y') . '-%')
                    ->orderByRaw("CAST(SUBSTRING_INDEX(code, '-', -1) AS UNSIGNED) DESC")
                    ->first();

                if ($lastProduct) {
                    $lastCode = explode('-', $lastProduct->code);
                    $lastNumber = intval(end($lastCode));
                } else {
                    $lastNumber = 0;
                }

                $code = $office->code . '-' . $category->code . '-' . now()->format('y') . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            }
            
            $product->update([
                'name' => $request->name,
                'code' => $code,
                'photo' => $validateData['photo'],
                'category_id' => $request->category_id,
                'office_id' => $request->office_id,
                'type' => $request->product_type,
                'description' => $request->description,
                'is_active' => $request->is_active ?? $product->is_active,
                'updated_at' => now(),
            ]);

            DB::table('specifications')->where('product_id', $product->id)->update([
                'merk' => $request->merk,
                'type' => $request->type,
                'model' => $request->model,
                'serial_number' => $request->serial_number,
                'price' => $request->price,
                'due_date' => $request->due_date,
                'purchase_date' => $request->purchase_date,
                'warranty_date' => $request->warranty_date,
                'supplier_notes' => $request->supplier_notes,
                'updated_at' => now()
            ]);

            DB::commit();

            if ($product) {
                return redirect()->back()->with('success', 'Product updated successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to update product');
        }
    }
}
