@extends('partials/master')
@section('contenu')
<div class="row">
     
    @if (Auth::user()->role=='fournisseur')
        <div class="col text-start mt-5">   
            <a href="{{route('candidat.edit', Auth::user()->id)}}">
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
            <a href="{{route('candidat.edit', Auth::user()->id)}}">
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
                        <p>Nom: {{$candidat->name}}</p>
                        <p>NINEA: {{$candidat->ninea}}</p>
                        <p>Mail: {{$candidat->email}}</p>
                        <p>Adresse: {{$candidat->adresse}}</p>
                        <p>Tél: {{$candidat->tel}}</p>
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