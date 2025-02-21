<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.pages.users.index', [
            'menu' => 'Users',
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('admin.pages.users.create', [
            'menu' => 'Create User'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'role' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('users')->insert([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($result) {;
                return redirect()->route('users.index')->with('success', 'User created successfully');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {;
            return redirect()->back()->withInput()->with('error', 'Failed to create user');
        }
    }

    public function show(User $user)
    {
        $offices = Office::all();
        return view('admin.pages.users.detail', [
            'menu' => 'Detail User',
            'user' => $user,
            'offices' => $offices
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:5',
            'role' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $result = DB::table('users')->where('id', $user->id)->update([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active,
                'updated_at' => now(),
            ]);

            if ($result) {
                return redirect()->route('users.index')->with('success', 'User updated successfully');
            } else {
                throw new \Exception('Failed to update data');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update user');
        }
    }

}
