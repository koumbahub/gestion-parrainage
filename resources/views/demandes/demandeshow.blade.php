@extends('partials/master')
@section('contenu')
<div class="row mt-5">
    <div class="row ">    
    @if (Auth::user()->role=='agent')
        @if ($demande->Statut=='Validée')
        <div class="text-center">
            <a href="/agrements/{{$demande->agrement->id}}/show">
                <button type="button" class="btn btn-success ">Voir agrément</button>
            </a>
        </div>
        @elseif ($demande->Statut=='Rejetée')
        <div class="text-center">
            <a href="#">
                <button type="button" class="btn btn-success">Notifier fournisseur</button>
            </a>
        </div>
        @else 
        
        <div class="col text-end">
            <form method='post' action="{{route('demandes.update', $demande->id)}}">
            @csrf
            @method('put')
                <input type="hidden" value="Validée" name="Statut"> 
                <button type="submit" class="btn btn-success">Valider demande</button>
            </form>
        </div> 
        <div class="col text-start">   
            <form method='post' action="{{route('demandes.update', $demande->id)}}">
            @csrf
            @method('put')
                <input type="hidden" value="Rejetée" name="Statut"> 
                <button type="submit" class="btn btn-danger">Rejeter demande</button>
            </form>
        </div>
       
        @endif
    @endif    
    </div>
    <div class="col-6">
        <div class="card mt-5">
                <div class="card-header">
                    Founisseur
                </div>
                <div class="card-body">
                    <blockquote class="blockquote mb-0">
                    <footer class="blockquote-footer">    
                        <p>Nom: {{$provider->name}}</p>
                        <p>Mail: {{$provider->email}}</p>
                        <p>NINEA: {{$provider->ninea}}</p>
                        <p>Adresse: {{$provider->adresse}}</p>
                        <p>Tél: {{$provider->tel}}</p>
                    </footer>
                    </blockquote>
                </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card mt-5">
            <div class="card-header">
                    Services
            </div>
            <div class="card-body">
                <blockquote class="blockquote mb-0">
                    <footer class="blockquote-footer">
                    @foreach($services as $service)    
                        <p><li>{{$service->nom}}</li></p>
                    @endforeach    
                    </footer>
                </blockquote>
            </div>
        </div>
    </div>

</div>
@endsection