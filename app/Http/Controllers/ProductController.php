<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view(
            'admin.pages.products.index',[
                'menu' => 'Products',
                'products' => $products
            ]);
    }
     public function show($Request)
    {
        return view('admin.pages.products.detail');
    }
}
