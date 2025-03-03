@extends('partials/master')
@section('contenu')
<div class="container-fluid px-4">

    <h3 class="mt-4">Services</h3>
    @if(Auth::user()->role=='fournisseur')
    <form action="/providers/{{Auth::user()->id}}/update" method="post"> 
        @csrf
        @method('put')
        <input type="hidden" name="provider_page" value=1>
        <div class="row">
                <div class="col-5">
                    <div class="card mb-4 mt-5">
                        <div class="card-header">
                            Services actifs
                        </div>
                        <div class="card-body">
                            <ul>
                                @foreach (Auth::user()->services as $service)
                                <li>{{$service->nom}}</li>
                                @endforeach
                            </ul>  
                                

                           
                        </div>
                    </div> 
                </div>
                <div class="col-7">
                    <ol class="breadcrumb mb-5">
                    </ol>
                    <div class="card mb-4">
                        <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Listes des services
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Selection</th>   
                                        <th>Nom</th>
                                
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                    @foreach ($services as $service)
                                    <tr>
                                        <td><input type="checkbox" name='services[]' value='{{$service->id}}' <?=in_array($service->id, $service_id)?'checked':''?>></td>
                                        <td>{{$service->nom}}</td>
                                        
                                    </tr>        
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
        </div>
        <div class='text-center'>
            <button type="submit" class="btn btn-success btn-lg">Mettre à jour</button>
        </div>
    </form>
    @else
    <ol class="breadcrumb mb-4">
    </ol>
    <div class="card mb-4">
        <div class="card-body">
        
        <a  href="/services/create">
            <button type="button" class="btn btn-success">Nouveau service</button>
        </a>
        
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Listes des services
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Nom</th>
                    </tr>
                </thead>

                <tbody>
                    
                    @foreach ($services as $service)
                    <tr>
                        <td>{{$service->nom}}</td>
                    </tr>        
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection 