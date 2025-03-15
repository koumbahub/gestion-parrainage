@extends('partials/master')

@section('contenu')
<div class="row">
    @if (Auth::check() && Auth::user()->role == 'candidat')
        <div class="col text-start mt-5">   
            <a href="{{route('candidat.edit', Auth::user()->id)}}">
                <button type="button" class="btn btn-dark">Mettre à jour</button>
            </a>
        </div>
    @endif
</div>  

<div> 
    <div class="card mt-5">
        <div class="card-header">
            Candidat
        </div>
        <div class="card-body">
            <blockquote class="blockquote mb-0">
                <footer class="blockquote-footer">    
                    <p>Nom: {{$candidat->name}}</p>
                    <p>Prénom: {{$candidat->prenom}}</p>
                    <p>CIN: {{$candidat->numero_cin}}</p>
                    <p>Numéro électeur: {{$candidat->numero_electeur}}</p>
                    <p>Date naissance: {{$candidat->date_naissance}}</p>
                    <p>Lieu naissance: {{$candidat->lieu_naissance}}</p>
                    <p>Email: {{$candidat->email}}</p>
                    <p>Téléphone: {{$candidat->telephone}}</p>
                    <p>Parti: {{$candidat->parti}}</p>
                    <p>Slogan: {{$candidat->slogan}}</p>
                    <p>Photo: <img src="{{ asset('storage/' . $candidat->photo) }}" alt="Photo du candidat" width="100"></p> <!-- En supposant que la photo est stockée dans 'storage' -->
                    <p>Couleurs: {{$candidat->couleurs}}</p>
                    <p>URL: <a href="{{$candidat->url}}" target="_blank">{{$candidat->url}}</a></p> <!-- Ajout d'un lien cliquable pour l'URL -->
                </footer>
            </blockquote>
        </div>
    </div>
    <div>
        <p></p>
    </div>
        
    <div class='text-center'> 
            <form action="{{ route('candidats.generateCode', $candidat->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-lg">Générer nouveau code</button>
            </form>
    </div>
</div>
@endsection
