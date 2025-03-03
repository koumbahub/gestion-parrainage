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
        $users=User::where ('role','admin')-> orWhere ('role', 'agent') ->get();
        //dd($users)
        return view('userindex',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('usercreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        

        $user=new User;
        $user->name=$request->nom;
        $user->role=$request->role;
        $user->email=$request->email;
        $user->password='123mdp';
        $user->save();
        //Rediriger vers la page liste users
        return redirect('/users/index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // dd($user);
        return view('useredit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $user->name=$request->nom;
        $user->role=$request->role;
        $user->email=$request->email;
        $user->save();
        //Rediriger vers la page liste users
        return redirect('/users/index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        
        $user->delete();  
        //Rediriger vers la page liste users
        return redirect('/users/index');
    }

    public function reset(Request $request, User $user)
    {
       
        $user->password='123mdp';
        $user->save();
        //Rediriger vers la page liste users
        return redirect('/users/index');
    }
}
