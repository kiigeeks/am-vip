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
        $qr = QrCode::format('svg')->size(1500)->generate($product->code);

        return view('admin.pages.products.detail', [
            'menu' => 'Detail Product',
            'product' => $product,
            'qr' => $qr
        ]);
    }

    public function printQr(Request $request)
    {
        $productIds = explode(",", $request->query('products'));
        $products = Product::whereIn('id', $productIds)->get();

        return view('admin.pages.products.print_qr', compact('products'));
    }
}
