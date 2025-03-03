@extends('partials/master')
@section('contenu')
<div class="row">
     
    @if (Auth::user()->role=='fournisseur')
    @if (Auth::user()->demandes->where('Statut','=','soumise' || 'Statut','=','Validée' || 'Statut','=','Rejetée')->count()==0)
        <div class="col text-end mt-5" >
            <form method='post' action="{{route('demandes.store')}}">
            @csrf
                <button type="submit" class="btn btn-success">Soumettre demande</button>
            </form>
        </div> 
        <div class="col text-start mt-5">   
            <a href="{{route('provider.edit', Auth::user()->id)}}">
                <button type="button" class="btn btn-dark">Metrre à jour</button>
            </a>
        </div>
    @endif    
    @endif
        
    @if (Auth::user()->role=='agent')
    <div >
        <div class="col text-end" >
            <form method='post' action="{{route('demandes.update')}}">
            @csrf
                <button type="submit" class="btn btn-success">Valider demande</button>
            </form>
        </div> 
        <div class="col text-start">   
            <a href="{{route('provider.edit', Auth::user()->id)}}">
                <button type="button" class="btn btn-danger">Rejeter demande</button>
            </a>
        </div>
    </div>
    @endif

</div>  
<div class="row "> 
    <div class="col-6">
        <div class="card mt-5">
                <div class="card-header">
                    Founisseur
                </div>
                <div class="card-body">
                    <blockquote class="blockquote mb-0">
                    <footer class="blockquote-footer">    
                        <p>Nom: {{$provider->name}}</p>
                        <p>NINEA: {{$provider->ninea}}</p>
                        <p>Mail: {{$provider->email}}</p>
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