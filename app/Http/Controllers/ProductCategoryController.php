<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductCategoryController extends Controller
{
    public function index(){
        $categories = ProductCategory::all();
        return view ('admin.pages.product_categories.index', [
            'menu' => 'Product Categories',
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return view('admin.pages.product_categories.create', [
            'menu' => 'Create Product Category'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:product_categories,slug',
            'description' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('product_categories')->insert([
                'name' => $request->name,
                'slug' => $request->slug,
                'description' => $request->description,
                'is_active' => $request->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($result) {
                return redirect()->route('product_categories.index')->with('success', 'Product category created successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {;
            return redirect()->back()->withInput()->with('error', 'Failed to create product category');
        }
    }
}
