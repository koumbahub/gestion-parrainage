@extends('partials/master')
@section('contenu')
<div class="card mb-4 mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Formulaire de mise à jour d'un utilisateur
    </div>
    <div class="card-body">

        <form action="/users/{{$user->id}}/update" method="post"> 
            @csrf
            @method('put')
            <div class="mb-3 row">
                <label for="inputUser" class="col-sm-2 col-form-label">Nom</label>
                <div class="col-sm-10 mb-3">
                <input type="input" name="nom" class="form-control" id="inputUser" value="{{$user->name}}">
                </div>

                <label for="inputUser" class="col-sm-2 col-form-label">Rôle</label>
                <div class="col-sm-10 mb-3 form-group">
                    <select name="role" class="form-control" id="role" required>
                            <option value="admin" <?=$user->role=='admin'?'selected':''?>>Admin</option>
                            <option value="agent" <?=$user->role=='agent'?'selected':''?>>Agent</option>
                    </select>
                </div>

                <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10 mb-3">
                    <input type="email" name="email" class="form-control" id="inputUser" value="{{$user->email}}">
                </div>


            </div>

            <div class='text-center'>
                <button type="submit" class="btn btn-success">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>        
@endsection