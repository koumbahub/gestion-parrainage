<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $users=User::where ('role','admin')->orWhere ('role', 'agent') ->get();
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
        // Validation des champs communs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'role' => 'required|in:candidat,electeur',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
    
        // Validation conditionnelle selon le rôle
        if ($request->role == 'candidat') {
            $validated += $request->validate([
                'parti' => 'required|string|max:255', //  Devient obligatoire seulement pour un candidat
                'slogan' => 'nullable|string|max:255',
                'couleurs' => 'nullable|string|max:255',
            ]);
        } elseif ($request->role == 'electeur') {
            $validated += $request->validate([
                'sexe' => 'required|in:M,F', // Obligatoire pour les électeurs
                'adresse' => 'required|string|max:255',
                'bureau_vote' => 'required|string|max:255',
            ]);
        }
    
        // Création de l'utilisateur
        $user = User::create([
            'name' => $validated['name'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            
            // Champs spécifiques au candidat
            'parti' => $request->role == 'candidat' ? $request->parti : null,
            'slogan' => $request->role == 'candidat' ? $request->slogan : null,
            'couleurs' => $request->role == 'candidat' ? $request->couleurs : null,
    
            // Champs spécifiques à l’électeur
            'sexe' => $request->role == 'electeur' ? $request->sexe : null,
            'adresse' => $request->role == 'electeur' ? $request->adresse : null,
            'bureau_vote' => $request->role == 'electeur' ? $request->bureau_vote : null,
        ]);
    
        Auth::login($user); // Connexion après l'inscription
    
        // Redirection en fonction du rôle
        return redirect($user->role == 'candidat' ? 'electeurs/index' : '/electeur/index');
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

        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'role' => 'required|in:admin,agent',
            'email' => 'required|email|unique:users,email,' . ($user->id ?? ''),
        ]);

        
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
       
        $user->password=bcrypt('123mdp');
        $user->save();
        //Rediriger vers la page liste users
        return redirect('/users/index');
    }
}
