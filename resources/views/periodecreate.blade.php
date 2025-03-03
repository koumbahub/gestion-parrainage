@extends('partials/master')
@section('contenu')
<div class="card mb-4 mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Formulaire de création de service
    </div>
    <div class="card-body">

        <form action="/services/store" method="post"> 
            @csrf
            <div class="mb-3 row">
                <label for="inputService" class="col-sm-2 col-form-label">Nom service</label>
                <div class="col-sm-10 mb-3">
                <input type="input" name="nom" class="form-control" id="inputService">
                </div>
            </div>

            <div class='text-center'>
                <button type="submit" class="btn btn-success">Créer</button>
            </div>
        </form>
    </div>
</div>        
@endsection

