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
                            <label for="inputNom" class="col-sm-2 col-form-label">Nom</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="inputNom" required>

                            </div>


                            <label for="inputPrenom" class="col-sm-2 col-form-label">Prenom</label>
                            <div class="col-sm-10 mb-3">
                               <input type="text" name="prenom" value="{{ old('prenom') }}" class="form-control" id="inputPrenom" required>
                           
                            </div>

                            
                            <label for="inputCIN" class="col-sm-2 col-form-label">CIN</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="numero_cin" value="{{ old('numero_cin') }}" class="form-control" id="inputCIN" required>
                           
                            </div>


                            <label for="inputNumero" class="col-sm-2 col-form-label">Numéro élécteur</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="numero_electeur" value="{{ old('numero_electeur') }}" class="form-control" id="inputNumero" required>
                         
                            </div>



                            <label for="inputDate" class="col-sm-2 col-form-label">Date naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="form-control" id="inputDate" required>
                            </div>


                            <label for="inputLieu" class="col-sm-2 col-form-label">Lieu naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="lieu_naissance" value="{{ old('lieu_naissance') }}" class="form-control" id="inputLieu" required>
                            </div>

                            <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 mb-3">
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="inputEmail" required>
                            </div>
                            
                            <label for="inputSexe" class="col-sm-2 col-form-label">Sexe</label>
                            <div class="col-sm-10 mb-3">
                                <select name="sexe" class="form-control" required>
                                    <option value="" disabled {{ old('sexe') ? '' : 'selected' }}>Sélectionnez le sexe</option>
                                    <option value="masculin" {{ old('sexe') == 'masculin' ? 'selected' : '' }}>Masculin</option>
                                    <option value="feminin" {{ old('sexe') == 'feminin' ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>

                            <label for="inputBureau" class="col-sm-2 col-form-label">Bureau de vote</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="bureau_vote" value="{{ old('bureau_vote') }}" class="form-control" id="inputBureau" required>
                           
                            </div>
                            

                            <label for="inputAdresse" class="col-sm-2 col-form-label">Adresse</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="adresse" value="{{ old('adresse') }}" class="form-control" id="inputAdresse" required>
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