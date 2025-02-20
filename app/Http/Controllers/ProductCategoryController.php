<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index(){
        $categories = ProductCategory::all();
        return view ('admin.pages.product_categories.index', [
            'menu' => 'Product Categories',
            'categories' => $categories
        ]);
    }
}
