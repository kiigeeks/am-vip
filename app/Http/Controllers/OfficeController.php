<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index(){
        $offices = Office::all();
        return view ('admin.pages.offices.index', [
            'menu' => 'Offices',
            'offices' => $offices
        ]);
    }
}
