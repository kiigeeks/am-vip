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

        return view('admin.pages.index', [
            'menu' => 'Dashboard',
            'offices' => $offices,
            'products' => $products,
            'users' => $users
        ]);
    }
}
