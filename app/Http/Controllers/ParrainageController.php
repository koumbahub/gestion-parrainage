<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Parrainage;
use App\Models\Electeur;
use App\Models\Candidat;
use App\Models\User;

use Auth;

class ParrainageController extends Controller
{
    public function index()
    {
        $parrainages = Parrainage::all();
        return view('parrainages/parrainageindex',compact('parrainages'));
    }
    

    public function create()
    {
        $electeurs = User::where('role', 'electeur')->get();
        $candidats = User::where('role', 'candidat')->get();

        return view('parrainages/parrainagecreate', compact('electeurs', 'candidats'));
    
    }

    public function store(Request $request)
    {
        $request->validate([
            'electeur_id' => 'required|exists:users,id',
            'candidat_id' => 'required|exists:users,id',
            'code_validation' => 'required|unique:parrainages',
            
        ]);

        // Vérifier si l'électeur a déjà parrainé un candidat
        if (Parrainage::where('electeur_id', $request->electeur_id)->exists()) {
            return back()->withErrors(['error' => 'Cet électeur a déjà parrainé un candidat.']);
        }

        Parrainage::create([
            'electeur_id' => $request->electeur_id,
            'candidat_id' => $request->candidat_id,
            'code_validation' =>$request->code_validation
    
        ]);

         //Rediriger vers la page liste parrainages
        return redirect()->route('/parrainages/index')->with('Parrainage enregistré avec succès.');
    }

    public function show($id)
    {
        $parrainage = Parrainage::find($id);
        return view('parrainages/parrainageshow', compact('parrainage'));
    }

    public function edit(Parrainage $parrainage)
    {
        return view('parrainages/parrainageedit',compact('parrainage'));
    }
    
    public function update(Request $request, Parrainage $parrainage)
    {

            // Validation des données
            $request->validate([
                'electeur_id' => 'required|exists:users,id',
                'candidat_id' => 'required|exists:users,id',
                'code_validation' => 'required|unique:parrainages,code_validation,' . $parrainage->id,
            ]);
        
            // Vérifier si l'électeur a déjà parrainé un candidat (sauf si c'est le même parrainage)
            if (Parrainage::where('electeur_id', $request->electeur_id)
                ->where('id', '!=', $parrainage->id)
                ->exists()) {
                return back()->withErrors(['error' => 'Cet électeur a déjà parrainé un candidat.']);
            }
        
            // Mise à jour des informations du parrainage
            $parrainage->update([
                'electeur_id' => $request->electeur_id,
                'candidat_id' => $request->candidat_id,
                'code_validation' => $request->code_validation,
                'date_parrainage' => now(),
            ]);
        
            // Redirection avec message de succès
            return redirect()->route('/parrainages/index')->with('success', 'Parrainage mis à jour avec succès.');
         
    }


    public function destroy(Parrainage $parrainage)
    {

        $parrainage->delete(); 
        //Rediriger vers la page liste parrainages
        return redirect('/parrainages/index')->with('success','Parrainage supprimé avec succès.');
    }
}
