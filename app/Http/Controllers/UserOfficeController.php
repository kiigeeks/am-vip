<?php

namespace App\Http\Controllers;

use App\Models\UserOffice;
use DB;
use Dotenv\Validator;
use Illuminate\Http\Request;

class UserOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $result = DB::table('user_offices')->insert([
                'user_id' => $request->user_id,
                'office_id' => $request->office_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if ($result) {
                return redirect()->route('users.show', encode_id($request->user_id))->with('success', 'User office has been added');
            } else {
                throw new \Exception('Failed to insert data');
            }
        } catch (\Exception $e) {
            ;
            return redirect()->back()->withInput()->with('error', 'Failed to add user office');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(UserOffice $userOffice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserOffice $userOffice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserOffice $userOffice)
    {


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserOffice $userOffice)
    {
        $result = UserOffice::destroy($userOffice->id);

        if ($result) {
            return back()->with('success', 'User office has been deleted');
        } else {
            return back()->with('error', 'Failed to delete user office');
        }
    }
}
