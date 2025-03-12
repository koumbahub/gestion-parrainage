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
                                <input type="text" name="name" class="form-control" id="inputUser" value="{{ old('nom') }}" required>
                                @error('nom')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <label for="inputUser" class="col-sm-2 col-form-label">Prenom</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="prenom" class="form-control" id="inputUser" value="{{ old('prenom') }}" required>
                                @error('prenom')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                
                            </div>
                
                            <label for="inputCandidat" class="col-sm-2 col-form-label">CIN</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="numero_cin" class="form-control" id="inputCandidat" value="{{ old('numero_cin') }}" required>
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Numéro élécteur</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="numero_electeur" class="form-control" id="inputCandidat" value="{{ old('numero_electeur') }}" >
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Date naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="date" name="date_naissance" class="form-control" id="inputCandidat" value="{{ old('date_naissance') }}" required>
                                @error('date_naissance')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Lieu naissance</label>
                            <div class="col-sm-10 mb-3">
                                <input type="input" name="lieu_naissance" class="form-control" id="inputCandidat" value="{{ old('lieu_naissance') }}">
                                
                            </div>

                            <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 mb-3">
                                <input type="email" name="email" class="form-control" id="inputUser" value="{{ old('email') }}"required>
                            </div>
                            
                            <label for="inputCandidat" class="col-sm-2 col-form-label">Tel</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="tel" class="form-control" id="inputCandidat" value="{{ old('tel') }}">
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Parti</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="parti" class="form-control" id="inputCandidat" value="{{ old('parti') }}">
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Slogan</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="slogan" class="form-control" id="inputCandidat" value="{{ old('slogan') }}">
                            </div>
                            
                            <label for="inputCandidat" class="col-sm-2 col-form-label">Photo</label>
                            <div class="col-sm-10 mb-3">
                                <input type="file" name="photo" class="form-control" id="inputCandidat" accept="image/*">
                                @error('photo')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <label for="inputCandidat" class="col-sm-2 col-form-label">Couleurs</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="couleurs" class="form-control" id="inputCandidat" value="{{ old('couleurs') }}">
                            </div>
                            
                            <label for="inputCandidat" class="col-sm-2 col-form-label">URL</label>
                            <div class="col-sm-10 mb-3">
                                <input type="url" name="url" class="form-control" id="inputCandidat" value="{{ old('url') }}">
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