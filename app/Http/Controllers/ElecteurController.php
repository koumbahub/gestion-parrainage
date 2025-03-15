<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ElecteurController extends Controller
{
    public function index()
    {
        $electeurs = User::where('role', 'electeur')->get();
        return view('electeurs/electeurindex',compact('electeurs'));
    }

    public function create()
    {
        return view ('electeurs/electeurcreate');
    }

    public function store(Request $request)
    {
        // Validation des champs du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_cin' => 'required|string|max:20|unique:users,numero_cin',
            'numero_electeur' => 'required|string|max:20|unique:users,numero_electeur',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'sexe' => 'required|in:masculin,feminin',  

            'bureau_vote' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        $user->role = 'electeur';
        $user->numero_cin = str_replace(' ', '', $request->numero_cin);
        $user->numero_electeur = str_replace(' ', '', $request->numero_electeur);
        $user->date_naissance = $request->date_naissance;
        $user->lieu_naissance = $request->lieu_naissance;
        $user->email = $request->email;
        $user->sexe = $request->sexe;
        $user->bureau_vote = $request->bureau_vote;
        $user->adresse = $request->adresse;
        $user->password = bcrypt('123mdp');  // Mot de passe par défaut
        $user->save();

        return redirect()->route('list.electeurs')->with('success', 'Électeur créé avec succès.');

    }
    
    public function show($id)
    { 
        $electeur = User::find($id);

        if (!$electeur) {
            return redirect()->route('list.electeurs')->with('error', 'Électeur non trouvé');
        }

        return view('electeurs/electeurshow', compact('electeur'));
    }

    public function edit($id)
    {
        $electeur = User::find($id);
        return view('electeurs/electeuredit',compact('electeur'));
    }


        public function update(Request $request, $id)
    {
        $electeur = User::find($id);
        
        if (!$electeur) {
            return redirect()->route('list.electeurs')->with('error', 'Électeur non trouvé');
        }

        // Validation des champs du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:20|unique:users,cin,'.$electeur->id,
            'numero_electeur' => 'required|string|max:20|unique:users,numero_electeur,'.$electeur->id,
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$electeur->id,
            'sexe' => 'required|in:masculin,feminin',
            'bureau_vote' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
        ]);

        // Mise à jour des informations
        $electeur->name = $request->name;
        $electeur->prenom = $request->prenom;
        $electeur->cin = str_replace(' ', '', $request->cin);
        $electeur->numero_electeur = str_replace(' ', '', $request->numero_electeur);
        $electeur->date_naissance = $request->date_naissance;
        $electeur->lieu_naissance = $request->lieu_naissance;
        $electeur->email = $request->email;
        $electeur->sexe = $request->sexe;
        $electeur->bureau_vote = $request->bureau_vote;
        $electeur->adresse = $request->adresse;
        $electeur->save();

        // Redirection après mise à jour
        return redirect()->route('electeur.show', $id)->with('message', 'Électeur mis à jour avec succès');
    }

    
    public function destroy($id)
    {
        $electeur = User::find($id);
        $electeur->delete();
        return redirect('/electeurs/index')->with('message', 'Électeur supprimé avec succès.');
    }
}
