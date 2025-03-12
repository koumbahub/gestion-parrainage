@extends('partials/master')
@section('contenu')
@if (Auth::user()->role=='agent')
<div class="card mb-4 mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Formulaire de mise à jour d'une période de parrainage
    </div>
    <div class="card-body">

        <form action="/periodes/{{$periode->id}}/update" method="post"> 
            @csrf
            @method('put')
            <div class="mb-3 row">
                <label for="inputperiode" class="col-sm-2 col-form-label">Date début</label>
                <div class="col-sm-10 mb-3">
                <input type="input" name="date_debut" class="form-control" id="inputperiode" value="{{$periode->date_debut}}">
                </div>

                <label for="inputPeriode" class="col-sm-2 col-form-label">Date fin</label>
                <div class="col-sm-10 mb-3">
                <input type="input" name="date_fin" class="form-control" id="inputperiode" value="{{$periode->date_fin}}">
                </div>
            </div>

            <div class='text-center'>
                <button type="submit" class="btn btn-success">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endif        
@endsection