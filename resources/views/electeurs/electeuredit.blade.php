@extends('partials/master')
@section('contenu')
<form action="/providers/{{$provider->id}}/update" method="post"> 
    @csrf
    @method('put')
        <div class="row">
            <div class="col-5">
                <div class="card mb-4 mt-5">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Formulaire de mise à jour d'un fournisseur
                    </div>
                    <div class="card-body">
                        <div class="mb-3 row">
                            <label for="inputProvider" class="col-sm-2 col-form-label">Nom</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="nom" class="form-control" id="inputProvider" value="{{$provider->name}}">
                            </div>

                            <label for="inputProvider" class="col-sm-2 col-form-label">NINEA</label>
                            <div class="col-sm-10 mb-3 form-group">
                                <input type="text" name="ninea" class="form-control" id="inputProvider" value="{{$provider->ninea}}">  
                            </div>

                            <label for="inputProvider" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10 mb-3">
                                <input type="email" name="email" class="form-control" id="inputProvider" value="{{$provider->email}}">
                            </div>

                            <label for="inputProvider" class="col-sm-2 col-form-label">Adresse</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="adresse" class="form-control" id="inputProvider" value="{{$provider->adresse}}">
                            </div>

                            <label for="inputProvider" class="col-sm-2 col-form-label">Tel</label>
                            <div class="col-sm-10 mb-3">
                                <input type="text" name="tel" class="form-control" id="inputProvider" value="{{$provider->tel}}">
                            </div>
                        </div>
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
@endsection