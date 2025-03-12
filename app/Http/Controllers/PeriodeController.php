<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;
use Auth;

class PeriodeController extends Controller
{

    public function __construct()
    {
        // Restrict access to admin only
        $this->middleware('role:admin');
    }

    
    public function index()
    {
        $periodes = Periode::all();
        return view('periodeindex',compact('periodes'));

    }

    public function create()
    {
        return view('periodecreate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        Periode::create($validated);
        //Rediriger vers la page liste periodes
        return redirect('/periodes/index');

    }

    public function show($id)
    {
        $periode = Periode::find($id);
        return view('periodeshow', compact('periode'));

    }

    public function edit(periode $periode)
    {
        return view('periodeedit',compact('periode'));
    }



    public function destroy(periode $periode)
    {
        
        $periode->delete();  
        //Rediriger vers la page liste periodes
        return redirect('/periodes/index');
    }


    
   
}
