@extends('partials/master')
@section('contenu')
<form action="/candidats/{{$candidat->id}}/update" method="post"> 
    @csrf
    @method('put')
        <div>
                <div class="card mb-4 mt-5">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Formulaire de mise à jour d'un candidat
                    </div>
                    <div class="card-body">
                    <div class="mb-3 row">
                    <label for="inputUser" class="col-sm-2 col-form-label">Nom</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="nom" class="form-control" id="inputUser">
                    </div>

                    <label for="inputUser" class="col-sm-2 col-form-label">Prenom</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="ninea" class="form-control" id="inputUser">
                        
                    </div>
                    
                    <label for="inputCandidat" class="col-sm-2 col-form-label">CIN</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="email" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Numéro élécteur</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="email" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Date naissance</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="email" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Lieu naissance</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="email" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="adresse" class="form-control" id="inputUser">
                    </div>
                    
                    <label for="inputCandidat" class="col-sm-2 col-form-label">Tel</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="tel" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Parti</label>
                    <div class="col-sm-10 mb-3">
                        <input type="input" name="email" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Slogan</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="adresse" class="form-control" id="inputCandidat">
                    </div>
                    
                    <label for="inputCandidat" class="col-sm-2 col-form-label">Photo</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="tel" class="form-control" id="inputCandidat">
                    </div>

                    <label for="inputCandidat" class="col-sm-2 col-form-label">Couleurs</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="adresse" class="form-control" id="inputCandidat">
                    </div>
                    
                    <label for="inputCandidat" class="col-sm-2 col-form-label">URL</label>
                    <div class="col-sm-10 mb-3">
                        <input type="text" name="tel" class="form-control" id="inputCandidat">
                    </div>
                   
                </div>
                    </div>
                </div>         
        </div>
        <div class='text-center'>
            <button type="submit" class="btn btn-success btn-lg">Mettre à jour</button>
        </div>
</form> 
@endsection