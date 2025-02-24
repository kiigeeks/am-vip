<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view(
            'admin.pages.products.index',
            [
                'menu' => 'Products',
                'products' => $products
            ]
        );
    }

    public function show(Product $product)
    {   
        $qr = QrCode::format('svg')->size(1500)->generate(env('APP_URL') . '/products/public-detail/' . $product->code);

        return view('admin.pages.products.detail', [
            'menu' => 'Detail Product',
            'product' => $product,
            'qr' => $qr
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
        return view('public.pages.index', compact('product'));
    }

    public function create()
    {
        $categories = ProductCategory::all();
        $offices = Office::all();
        return view('admin.pages.products.create', [
            'menu' => 'Create Product',
            'categories' => $categories,
            'offices' => $offices
        ]);
    
    }

     public function store(Request $request)
    {

        dd($request->all());
        $validator = Validator::make($request->all(), [
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'role' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('users')->insert([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($result) {;
                return redirect()->route('users.index')->with('success', 'User created successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {;
            return redirect()->back()->withInput()->with('error', 'Failed to create user');
        }
    }
}
