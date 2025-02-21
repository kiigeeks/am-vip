<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;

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
        ]);

        if ($result) {
            return redirect()->back()->with('success', 'Product gallery has been added');
        } else {
            return redirect()->back()->with('error', 'Failed to add product gallery');
        }
    }
}
