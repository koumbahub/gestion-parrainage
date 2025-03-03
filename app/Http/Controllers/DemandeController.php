<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Agrement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $demandes=Demande::all();
        $demandesvalidees=Demande::where('Statut','=','Validée')->get();
        $demandesrejetees=Demande::where('Statut','=','Rejetée')->get();
        $demandesenattente=Demande::where('Statut','=','soumise')->get();
        return view('demandes/demandeindex', compact('demandes','demandesvalidees','demandesrejetees','demandesenattente'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $demande=new Demande;
        $demande->dateSoumission=now();
        $demande->Statut='soumise';
        $demande->provider_id=Auth::user()->id;
        $demande->save();
        return back();

    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $demande)
    {
        $provider=$demande->provider;
        $services=$provider->services;
        return view ('demandes/demandeshow', compact('demande','provider','services'));
        

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Demande $demande)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Demande $demande)
    {
        //dd($request->all());
        $compteur=Agrement::all()->count();
        if ($request->Statut=='Rejetée'){
            $demande->Statut='Rejetée';
        }
        if ($request->Statut=='Validée'){
            $demande->Statut='Validée';
            $agrement=new Agrement;
            $agrement->numero='AGR'.date('Y').'-'.$compteur+1;
            $agrement->dateValidation=now();
            $agrement->demande_id=$demande->id;
            $agrement->save();
            $demande->agrement_id=$agrement->id;
        }
        $demande->agent_id=Auth::user()->id;
        $demande->save();
        return back();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande)
    {
        //
    }
}







class CodeValidationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $codes = CodeValidation::all();
        return view('codesvalidation/codevalidationindex', compact('codesvalidation'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('codesvalidation/codevalidationcreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'candidat_id' => 'required|exists:candidats,id',
            'date_envoi' => 'required|date',

        ]);

        CodeValidation::create($validated);
        return redirect('/codesvalidation/index');
    }

    /**
     * Display the specified resource.
     */
    public function show(CodeValidation $code_validation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CodeValidation $code_validation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CodeValidation $code_validation)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CodeValidation $code_validation, $id)
    {
        $code = CodeValidation::find($id);
        $code->delete();
        return redirect('/codesvalidation/index');
    }
}