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
        $user=new User;
        $user->role='electeur';
        $user->numero_electeur=$request->numero_electeur;
        $user->email=$request->email;
        $user->tel=$request->tel;
        $user->sexe=$request->sexe;
        $user->bureau_vote=$request->bureau_vote;
        $user->password='123mdp';
        $user->save();
        //Rediriger vers la page liste electeurs
        return back()->with('message','Electeur enregistré avec succés ');
    }
    
    public function show($id)
    {
        $electeur=User::find($id);
        return view('electeurs/electeurshow', compact('electeur'));
    }

    public function edit($id)
    {

        $electeur=User::find($id);
        return view('electeurs/electeuredit',compact('electeur'));
    }

    public function update(Request $request, $id)
    { 
        $electeur=User::find($id);
        if(isset($request->electeur_page)){
            //Rediriger vers la page liste electeurs
            return redirect('/electeurs/index');
        }
        else{
            $electeur->numero_electeur=$request->numero_electeur;
            $electeur->email=$request->email;
            $electeur->telephone=$request->telephone;
            $electeur->sexe=$request->sexe;
            $electeur->bureau_vote=$request->bureau_vote;
            $electeur->save();
            //Rediriger vers la page liste electeurs
            return redirect('/electeurs/'.$id.'/edit');
        }
    }

    public function destroy($id)
    {
        $electeur=User::find($id);
        $electeur->delete();  
        //Rediriger vers la page liste electeurs
        return redirect('/electeurs/index');
    }
}
