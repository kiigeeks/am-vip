<?php

namespace App\Http\Controllers;

use App\Models\ProductGallery;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductGalleryController extends Controller
{
    public function store(Request $request) {
        $rules = [
            'name' => 'required',
            'photo' => 'image|file',
        ];

        $validateData = $request->validate($rules);

        if ($request->file('photo')) {
            $validateData['photo'] = $request->file('photo')->store('product_galleries');
        } else {
            $validateData['photo'] = null;
        }

        $result = DB::table('product_galleries')->insert([
            'name' => $request->name,
            'product_id' => $request->product_id,
            'photo' => $validateData['photo'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($result) {
            return redirect()->back()->with('success', 'Product gallery has been added');
        } else {
            return redirect()->back()->with('error', 'Failed to add product gallery');
        }
    }

    public function destroy(ProductGallery $productGallery) {
        if ($productGallery->photo) {
            Storage::delete($productGallery->photo);
        }

        $result = ProductGallery::destroy($productGallery->id);

        if ($result) {
            return back()->with('success', 'Product gallery has been deleted');
        } else {
            return back()->with('error', 'Failed to delete product gallery');
        }
    }
}
