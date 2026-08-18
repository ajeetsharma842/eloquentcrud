<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=User::paginate(5);
        // $user=User::whereCity('Delhi')
        // ->toRawsql();
    //    -> ddRawsql();
    // $user=User::find([2,4,5],['age','city']);

        return view('home',compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
             User::create([
        'name' => $request->name,
        'email' => $request->email,
        'age' => $request->age,
        'city' => $request->city,
    ]);

    return redirect()->route('user.index')
    ->with('status','New User Add Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('viewsingle',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user=user::find($user->id);
        return view('singleuser',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $user=User::find($user->id)
                  ->update([

                   'name' => $request->name,
                    'email' => $request->email,
                    'age' => $request->age,
                    'city' => $request->city,


                  ]);

                  return redirect()->route('user.index')
                           ->with('status','Data successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user=User::find($user->id)
              ->delete();
              return redirect()->route('user.index')
                           ->with('status','Data successfully deleted');
    }
}
