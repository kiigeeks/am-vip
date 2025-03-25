<?php

namespace App\Http\Controllers;

use App\Models\Office;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::all();
        return view('admin.pages.offices.index', [
            'menu' => 'Offices',
            'offices' => $offices
        ]);
    }

    public function create()
    {
        return view('admin.pages.offices.create', [
            'menu' => 'Create Office'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'code' => 'required|unique:offices,code|regex:/^[A-Za-z]+$/|min:3|max:4',
            'slug' => 'required|unique:offices,slug',
            'address' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('offices')->insert([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'slug' => $request->slug,
                'address' => $request->address,
                'is_active' => $request->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($result) {
                //For super admin
                DB::table('user_offices')->insert([
                    'user_id' => 1,
                    'office_id' => Office::latest()->first()->id,
                ]);

                //For admin
                $admins = DB::table('users')->where('role', 'admin')->get();
                foreach ($admins as $admin) {
                    DB::table('user_offices')->insert([
                        'user_id' => $admin->id,
                        'office_id' => Office::latest()->first()->id,
                    ]);
                }

                return redirect()->route('offices.index')->with('success', 'Office created successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to create office');
        }
    }

    public function show($hash)
    {
        $id = decode_id($hash);
        if (!$id) abort(404);

        $office = Office::findOrFail($id);

        return view('admin.pages.offices.detail', [
            'menu' => 'Detail Office',
            'office' => $office
        ]);
    }

    public function update(Request $request, Office $office)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'code' => 'required|unique:offices,code,' . $office->id . '|regex:/^[A-Za-z]+$/|min:3|max:4',
            'slug' => 'required|unique:offices,slug,' . $office->id,
            'address' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('offices')->where('id', $office->id)->update([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'slug' => $request->slug,
                'address' => $request->address,
                'is_active' => $request->is_active,
                'updated_at' => now(),
            ]);

            if ($result) {
                return redirect()->route('offices.index')->with('success', 'Office updated successfully');
            } else {
                throw new \Exception('Failed to update data');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update office');
        }
    }
}
