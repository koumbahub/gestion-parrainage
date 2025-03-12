<?php

namespace App\Http\Controllers;


use App\Models\Electeur;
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
            'cin' => 'required|string|max:20|unique:electeurs,cin',
            'numero_electeur' => 'required|string|max:20|unique:electeurs,numero_electeur',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'sexe' => 'required|in:masculin,feminin',
            'bureau_vote' => 'required|string|max:255',
            'adresse' => 'required|string|max:255|max:255',
        ]);




        $user=new User;
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        $user->role='electeur';
        $user->cin = str_replace(' ', '', $request->cin);
        $user->numero_electeur = str_replace(' ', '', $request->numero_electeur);
        $user->date_naissance = $request->date_naissance;
        $user->lieu_naissance = $request->lieu_naissance;
        $user->email=$request->email;
        $user->sexe=$request->sexe;
        $user->bureau_vote=$request->bureau_vote;
        $user->adresse=$request->adresse;
        $user->password = bcrypt('123mdp');
        $user->save();
        //Rediriger vers la page liste electeurs
        return back()->with('message','Electeur enregistré avec succés ');
    }
    
    public function show($id)
    {
        //dd($id); 
        $electeur=User::find($id);

        // Vérifiez si l'électeur existe
        if (!$electeur) {
            return redirect()->route('list.electeurs')->with('error', 'Électeur non trouvé');
        }
        return view('electeurs/electeurshow', compact('electeur'));
    }

    public function edit($id)
    {

        $electeur=User::find($id);
        return view('electeurs/electeuredit',compact('electeur'));
    }

    public function update(Request $request, $id)
    {
        $electeur = User::find($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:20|unique:electeurs,cin',
            'numero_electeur' => 'required|string|max:20|unique:electeurs,numero_electeur',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'sexe' => 'required|in:masculin,feminin',
            'bureau_vote' => 'required|string|max:255',
            'adresse' => 'required|string|max:255|max:255',
        ]);


        // Mise à jour des informations
        $user=new User;
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        $user->role='electeur';
        $user->cin = str_replace(' ', '', $request->cin);
        $user->numero_electeur = str_replace(' ', '', $request->numero_electeur);
        $user->date_naissance = $request->date_naissance;
        $user->lieu_naissance = $request->lieu_naissance;
        $user->email=$request->email;
        $user->sexe=$request->sexe;
        $user->bureau_vote=$request->bureau_vote;
        $user->adresse=$request->adresse;
        $user->password = bcrypt('123mdp');
        $user->save();
        
        // Redirection après mise à jour
        return redirect()->route('electeur.show', $id)->with('message', 'Electeur mis à jour avec succès');
    }
    

    public function destroy($id)
    {
        $electeur=User::find($id);
        $electeur->delete();  
        //Rediriger vers la page liste electeurs
        return redirect('/electeurs/index');
    }
}
