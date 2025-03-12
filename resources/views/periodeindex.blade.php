@extends('partials/master')
@section('contenu')
<div class="container-fluid px-4">
@if(Auth::user()->role=='agent')
    <h3 class="mt-4">Gestion des périodes de parrainage</h3>
    
    <a href="/periodes/create">
        <button type="button" class="btn btn-success">Ajouter une nouvelle période</button>
    </a>
    
    <div class="card mb-4 mt-5">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Liste des périodes de parrainage
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($periodes as $periode)
                        <tr>
                            <td>{{$periode->date_debut}}</td>
                            <td>{{$periode->date_fin}}</td>
                            <td>
                                <a href="/periodes/{{$periode->id}}/edit">
                                    <button type="button" class="btn btn-primary">Modifier</button>
                                </a>
                                <form action="/periodes/{{$periode->id}}" method="post" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>        
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
</div>
@endsection
