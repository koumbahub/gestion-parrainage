@extends('partials/master')
@section('contenu')
<div class="row">
     
    @if (Auth::check() && Auth::user()->role == 'electeur')
        <div class="col text-start mt-5">   
            <a href="{{route('electeur.edit', Auth::user()->id)}}">
                <button type="button" class="btn btn-dark">Metrre à jour</button>
            </a>
        </div>
    @endif    
    
</div>  
<div> 
    @if(!$electeur)
        <p>Électeur non trouvé</p>
    @else
        <div class="card mt-5">
                <div class="card-header">
                    Electeur
                </div>
                <div class="card-body">
                    <blockquote class="blockquote mb-0">
                    <footer class="blockquote-footer">    
                        <p>Nom: {{$electeur->name}}</p>
                        <p>Prenom: {{$electeur->prenom}}</p>
                        <p>CIN: {{$electeur->numero_cin}}</p>
                        <p>Numéro électeur: {{$electeur->numero_electeur}}</p>
                        <p>Date naissance: {{$electeur->date_naissance}}</p>
                        <p>Lieu naissance: {{$electeur->lieu_naissance}}</p>
                        <p>Email: {{$electeur->email}}</p>
                        <p>Sexe: {{$electeur->sexe}}</p>
                        <p>Bureau de vote : {{$electeur->bureau_vote}}</p>
                        <p>Adresse: {{$electeur->adresse}}</p>
                    </footer>
                    </blockquote>
                </div>
        </div>
    @endif
</div>
@endsection