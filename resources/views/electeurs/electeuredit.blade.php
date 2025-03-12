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
                                <input type="text" name="name" value="{{ $electeur->name }}" class="form-control" id="inputUser" required>

                            </div>


                            <label for="inputUser" class="col-sm-2 col-form-label">Prenom</label>
                            <div class="col-sm-10 mb-3">
                               <input type="text" name="prenom" class="form-control" value="{{ $electeur->prenom }}" required>
                           
                            </div>

                            
                            <label for="inputElecteur" class="col-sm-2 col-form-label">CIN</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="cin" class="form-control" value="{{ $electeur->cin }}" required>
                           
                            </div>


                            <label for="inputElecteur" class="col-sm-2 col-form-label">Numéro élécteur</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="numero_electeur" class="form-control" value="{{ $electeur->numero_electeur }}" required>
                         
                            </div>



                            <label for="inputElecteur" class="col-sm-2 col-form-label">Date naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="date" name="date_naissance" class="form-control" value="{{ $electeur->date_naissance }}" required>
                            </div>


                            <label for="inputElecteur" class="col-sm-2 col-form-label">Lieu naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="lieu_naissance" class="form-control" value="{{ $electeur->lieu_naissance }}" required>
                            </div>

                            <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="email" class="form-control" value="{{ $electeur->email }}" required>
                            </div>
                            
                            <label for="inputElecteur" class="col-sm-2 col-form-label">Sexe</label>
                            <div class="col-sm-10 mb-3">
                                <select name="sexe" class="form-control" value="{{ $electeur->sexe }}" required>
                                    <option value="masculin">Masculin</option>
                                    <option value="feminin">Féminin</option>
                                </select>
                            </div>

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Bureau de vote</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="bureau_vote" class="form-control" value="{{ $electeur->bureau_vote }}" required>
                           
                            </div>
                            

                            <label for="inputElecteur" class="col-sm-2 col-form-label">Adresse</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="adresse" class="form-control" value="{{ $electeur->adresse }}" >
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