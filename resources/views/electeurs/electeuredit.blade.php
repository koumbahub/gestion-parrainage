@extends('partials/master')
@section('contenu')
<form action="/electeurs/{{$electeur->id}}/update" method="post"> 
    @csrf
    @method('put')
        <div>
                <div class="card mb-4 mt-5">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Formulaire de mise à jour d'un électeur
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
                            
                            <label for="inputElecteur" class="col-sm-2 col-form-label">CIN</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="email" class="form-control" id="inputElecteur">
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Numéro élécteur</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="email" class="form-control" id="inputElecteur">
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Date naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="email" class="form-control" id="inputElecteur">
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Lieu naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="email" class="form-control" id="inputElecteur">
                            </div>

                            <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="adresse" class="form-control" id="inputUser">
                            </div>
                            
                            <label for="inputElecteur" class="col-sm-2 col-form-label">Sexe</label>
                            <div class="col-sm-10 mb-3">
                                <select name="sexe" class="form-control" id="inputElecteur">
                                    <option value="masculin">Masculin</option>
                                    <option value="feminin">Féminin</option>
                                </select>
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Bureau de vote</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="email" class="form-control" id="inputElecteur">
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Adresse</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="adresse" class="form-control" id="inputElecteur">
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