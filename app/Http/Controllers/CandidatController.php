<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;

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
        $user=new User;
        $user->name=$request->nom;
        $user->name=$request->prenom;
        $user->role='candidat';
        $user->numero_electeur=$request->numero_electeur;
        $user->numero_cin=$request->numero_cin;
        $user->email=$request->email;
        $user->tel=$request->tel;
        $user->parti=$request->parti;
        $user->slogan=$request->slogan;
        $user->photo=$request->photo;
        $user->couleurs=$request->couleurs;
        $user->url=$request->url;
        $user->ninea=$request->ninea;
        $user->password='123mdp';
        $user->save();
        //Rediriger vers la page liste candidats
        return back()->with('message','Candidat enregistré avec succés ');

    }

    public function show($id)
    {
        $candidat=User::find($id);
        return view ('candidats/candidatshow', compact('candidat'));
    }

    public function edit($id)
    {
        $candidat=User::find($id);
        return view('candidats/candidatedit',compact('candidat'));
    
    }

    public function update(Request $request, $id)
    {
        $candidat=User::find($id);
        $candidat->name=$request->nom;
        $candidat->name=$request->prenom;
        $candidat->numero_electeur=$request->numero_electeur;
        $candidat->numero_cin=$request->numero_cin;
        $candidat->email=$request->email;
        $candidat->tel=$request->tel;
        $candidat->parti=$request->parti;
        $candidat->slogan=$request->slogan;
        $candidat->photo=$request->photo;
        $candidat->couleurs=$request->couleurs;
        $candidat->url=$request->url;
        $candidat->save();
        //Rediriger vers la page liste candidats
        return redirect('/candidats/'.$id.'/edit');


    }

    public function destroy($id)
    {
        $candidat=User::find($id);
        $candidat->delete();  
        //Rediriger vers la page liste candidats
        return redirect('/candidats/index');
    }
}
