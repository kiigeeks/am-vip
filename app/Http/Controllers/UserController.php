<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\User;
use Arr;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $offices = $user->user_offices()->with('office')->get()->pluck('office');

        $selectedOffice = $request->input('office_id', $offices->first()->id ?? null);

        $users = User::query();

        if ($selectedOffice != 'unassigned') {
            if (Auth::user()->role !== 'superadmin' && Auth::user()->role !== 'admin') {
                $users = $users->where(function ($query) use ($selectedOffice) {
                    $query->whereHas('user_offices', function ($q) use ($selectedOffice) {
                        $q->whereIn('office_id', Arr::wrap($selectedOffice));
                    });
                });

                $users->where('role', '!=', 'superadmin');
            }
            
            if (Auth::user()->role === 'manager') {
                $users = $users->where(function ($query) {
                    $query->whereNotIn('role', ['admin', 'manager'])
                          ->orWhere('id', '=', Auth::user()->id);
                });
            }
    
            if (Auth::user()->role === 'admin') {
                $users = $users->where(function ($query) {
                    $query->whereNotIn('role', ['superadmin'])
                          ->orWhere('id', '=', Auth::user()->id);
                });
            }

        } else {
            if (Auth::user()->role === 'manager') {
                $users = $users->where(function ($query) {
                    $query->whereNotIn('role', ['admin', 'manager'])
                          ->orWhere('id', '=', Auth::user()->id);
                });
            }
            $users = $users->whereDoesntHave('user_offices');
        }

        $users = $users->get();

        if ($request->ajax()) {
            return view('admin.pages.users.partials.table', compact('users'))->render();
        }

        return view('admin.pages.users.index', [
            'menu' => 'Users',
            'users' => $users,
            'offices' => $offices,
            'selectedOffice' => $selectedOffice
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

        DB::beginTransaction();

        try {
            $userId = DB::table('users')->insertGetId([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->role == 'admin') {
                $offices = DB::table('offices')->pluck('id');
                if ($offices->isNotEmpty()) {
                    foreach ($offices as $officeId) {
                        DB::table('user_offices')->insert([
                            'user_id' => $userId,
                            'office_id' => $officeId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('users.index')->with('success', 'User created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create user');
        }
    }

    public function show($hash)
    {
        $id = decode_id($hash);
        if (!$id) abort(404);

        $user = User::findOrFail($id);
    
        $offices = Auth::user()->user_offices()->with('office')->get()->pluck('office');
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
