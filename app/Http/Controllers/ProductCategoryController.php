<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use DB;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::all();
        return view('admin.pages.product_categories.index', [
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
            'code' => 'required|unique:product_categories,code|regex:/^[A-Za-z]+$/|min:3|max:4',
            'slug' => 'required|unique:product_categories,slug',
            'description' => 'nullable'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('product_categories')->insert([
                'name' => $request->name,
                'code' => strtoupper($request->code),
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
        } catch (\Exception $e) {
            ;
            return redirect()->back()->withInput()->with('error', 'Failed to create product category');
        }
    }
    public function show($hash)
    {   
        $id = decode_id($hash);
        if (!$id) abort(404);

        $product_category = ProductCategory::findOrFail($id);
        
        return view('admin.pages.product_categories.detail', [
            'menu' => 'Detail Product Category',
            'product_category' => $product_category
        ]);
    }

    public function update(Request $request, ProductCategory $productCategory)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'code' => 'required|unique:product_categories,code,' . $productCategory->id . '|regex:/^[A-Za-z]+$/|min:3|max:4',
            'slug' => 'required|unique:product_categories,slug,' . $productCategory->id,
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        try {
            $result = DB::table('product_categories')->where('id', $productCategory->id)->update([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'slug' => $request->slug,
                'description' => $request->description,
                'is_active' => $request->is_active,
                'updated_at' => now(),
            ]);

            if ($result) {
                return redirect()->route('product_categories.index')->with('success', 'Product category updated successfully');
            } else {
                throw new \Exception('Failed to update data');
            }
        } catch (\Exception $e) {
            ;
            return redirect()->back()->withInput()->with('error', 'Failed to update product category');
        }
    }
}
