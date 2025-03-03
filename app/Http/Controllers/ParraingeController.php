<?php

namespace App\Http\Controllers;

use App\Models\Parrainage;
use App\Models\Electeur;
use App\Models\Candidat;
use App\Models\User;
use Illuminate\Http\Request;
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
            'candidat_id' => 'required|exists:candidats,id',
            'code_validation' => 'required|unique:parrainages',
            
        ]);

        // Vérifier si l'électeur a déjà parrainé un candidat
        if (Parrainage::where('electeur_id', $request->electeur_id)->exists()) {
            return back()->withErrors(['error' => 'Cet électeur a déjà parrainé un candidat.']);
        }

        Parrainage::create([
            'electeur_id' => $request->electeur_id,
            'candidat_id' => $request->candidat_id,
    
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
        
    }


    public function destroy(Parrainage $parrainage)
    {

        $parrainage->delete(); 
        //Rediriger vers la page liste parrainages
        return redirect('/parrainages/index');
    }
}
