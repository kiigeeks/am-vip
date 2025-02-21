<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
}
