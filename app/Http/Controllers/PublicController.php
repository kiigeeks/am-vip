<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(){
        $offices = Office::count();
        $products = Product::count();
        $users = User::count();

        $available = Product::where('status', 'available')->count();
        $borrowed = Product::where('status', 'borrowed')->count();
        $maintenance = Product::where('status', 'maintenance')->count();
        $sold = Product::where('status', 'sold')->count();
        $damaged = Product::where('status', 'damaged')->count();

        $newest_products = Product::orderBy('created_at', 'desc')->limit(3)->get();

        return view('admin.pages.index', [
            'menu' => 'Dashboard',
            'offices' => $offices,
            'products' => $products,
            'users' => $users,
            'available' => $available,
            'borrowed' => $borrowed,
            'maintenance' => $maintenance,
            'sold' => $sold,
            'damaged' => $damaged,
            'newest_products' => $newest_products
        ]);
    }
}
