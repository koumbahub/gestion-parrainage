@extends('partials/master')
@section('contenu')
<div class="card mb-4 mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Créer un nouveau utilisateur
    </div>
    <div class="card-body">

        <form action="/users/store" method="post"> 
            @csrf
            <div class="mb-3 row">
                <label for="inputUser" class="col-sm-2 col-form-label">Nom</label>
                <div class="col-sm-10 mb-3">
                    <input type="input" name="nom" class="form-control" id="inputUser">
                </div>

                <label for="inputUser" class="col-sm-2 col-form-label">Rôle</label>
                <div class="col-sm-10 mb-3">
                    <select name="role" class="form-control" id="role" required>
                            
                            <option value="admin">Admin</option>
                            <option value="agent">Agent</option>
                    </select>
                </div>
                

                <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10 mb-3">
                    <input type="input" name="email" class="form-control" id="inputUser">
                </div>

              

                </div>

                <div class='text-center'>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
        </form>
    </div>
</div>        
@endsection