<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidatNewCodeMail;
use Illuminate\Support\Str;





class CandidatController extends Controller
{
    public function index()
    {
        $candidats=User::where('role','candidat')->get();
        return view('candidats/candidatindex',compact('candidats'));

    }

    public function create()
    {
       
        return view ('candidats/candidatcreate');
    }


public function store(Request $request)
{
   
    //dd($request->all()); // Vérifie si les données sont envoyées
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_electeur' => 'required|string|max:20',
            'numero_cin' => 'required|string|max:20',

            'date_naissance' => 'required|date|max:255',
            'lieu_naissance' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email', // Vérification d'unicité de l'email
            'telephone' => 'nullable|string|max:255',
            'parti' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'couleurs' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Gestion de l'upload de l'image
        $photoPath = null;
        if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('photos_candidats', 'public');
        }
        
        
        // Création d'un nouveau candidat
        $user = new User;
        $user->name = $request->name;
        $user->prenom = $request->prenom;
        $user->role = 'candidat';
        $user->numero_cin = str_replace(' ', '', $request->numero_cin);
        $user->numero_electeur = str_replace(' ', '', $request->numero_electeur);

        $user->date_naissance = $request->date_naissance;
        $user->lieu_naissance = $request->lieu_naissance;

        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->parti = $request->parti;
        $user->slogan = $request->slogan;
        $user->couleurs = $request->couleurs;
        $user->url = $request->url;
        $user->photo = $photoPath;
        $user->password = bcrypt('123mdp');
      
        $user->save();

        

        return redirect()->route('candidats.index')->with('success', 'Candidat créé avec succès !');
    }

}


    

    public function show($id)
    {
        $candidat=User::findOrFail($id);
        return view ('candidats/candidatshow', compact('candidat'));
    }

    public function edit($id)
    {
        $candidat=User::findOrFail($id);
        return view('candidats/candidatedit',compact('candidat'));
    
    }

    public function update(Request $request, $id)
    {
        $candidat = User::findOrFail($id);
    
        // Validation des données, y compris la photo
        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_electeur' => 'required|string|max:15',
            'numero_cin' => 'required|string|max:15',
            'date_naissance' => 'required|date|max:255',
            'lieu_naissance' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $candidat->id,
            'telephone' => 'nullable|string|max:255',
            'parti' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'couleurs' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation de l'image
            
        ]);

        // Récupération du candidat existant
        $candidat = User::findOrFail($id);

        // Initialisation de la variable $photoPath à null
        $photoPath = $candidat->photo;

        // Gestion de l'upload de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($candidat->photo) {
                Storage::disk('public')->delete($candidat->photo);
            }
            
            // Enregistrer la nouvelle photo
            $photoPath = $request->file('photo')->store('photos_candidats', 'public');
        }
       
        // Mise à jour des données du candidat
        $candidat->name = $request->input('name');
        $candidat->prenom = $request->input('prenom');
        $candidat->numero_cin = $request->input('numero_cin');
        $candidat->numero_electeur = $request->input('numero_electeur');
        $candidat->date_naissance = $request->input('date_naissance');
        $candidat->lieu_naissance = $request->input('lieu_naissance');
        $candidat->email = $request->input('email');
        $candidat->telephone = $request->input('telephone');
        $candidat->parti = $request->input('parti');
        $candidat->slogan = $request->input('slogan');
        $candidat->couleurs = $request->input('couleurs');
        $candidat->url = $request->input('url');
        $candidat->photo = $photoPath;    
        // Enregistrement des modifications
        $candidat->save();
        
        // Rediriger vers la page de modification avec un message de succès
        return redirect()->route('candidats.index', $candidat->id)->with('success', 'Candidat mis à jour avec succès.');

    }
    

    public function destroy($id)
    {
        $candidat=User::findOrFail($id);
        $candidat->delete();  
        //Rediriger vers la page liste candidats
        return redirect('/candidats/index')->with('message', 'Candidat supprimé avec succès');
    }


    public function generateNewCode($id)
    {
        // Trouver le candidat par ID
        $candidat = User::findOrFail($id);
    
        // Générer un nouveau code d'authentification
        $newCode = Str::random(10); // Code aléatoire de 10 caractères
    
        // Mettre à jour l'utilisateur avec le nouveau code
        $candidat->password = bcrypt($newCode); // Chiffrer le nouveau mot de passe
        $candidat->save();
    
        // Envoyer un email au candidat avec le nouveau code
        Mail::to($candidat->email)->send(new CandidatNewCodeMail($candidat, $newCode));
    
        // Rediriger avec un message de succès
        return view('candidat.show', compact('candidat'))->with('success', 'Nouveau code généré et envoyé par email.');

    }
    
    
}
