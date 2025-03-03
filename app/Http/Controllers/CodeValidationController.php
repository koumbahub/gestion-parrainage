<?php

namespace App\Http\Controllers;


use App\Models\CodeValidation;
use Illuminate\Http\Request;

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