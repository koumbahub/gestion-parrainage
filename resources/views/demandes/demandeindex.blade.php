@extends('partials/master')
@section('contenu')
<div class="container-fluid px-4">
    <h3 class="mt-4">Demandes </h3>
    @if (Auth::user()->role=='fournisseur')
    <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Listes des demandes
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Date de soumission</th>
                                <th>Statut</th>
                                <th>Fournisseur</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                            @foreach (Auth::user()->demandes as $demande)
                            <tr>
                                <td>{{$demande->dateSoumission}}</td>
                                <td>{{$demande->Statut}}</td>
                                <td>{{$demande->provider->name}}</td>
                                <td>
                                    <a href="{{route('demandes.show',$demande->id)}}">   
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                        </svg>
                                    </a>
                                    
                
                                </td>
                            </tr>        
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    @else

    <ol class="breadcrumb mb-4"></ol>
    
   
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Demandes en attente</button>
            <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Demandes validées</button>
            <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Demandes rejetées</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Liste des demandes en attente
                </div>
                <div class="card-body">
                    <table id="datatablesSimple2">
                        <thead>
                            <tr>
                                <th>Date de soumission</th>
                                <th>Statut</th>
                                <th>Fournisseur</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                            @foreach ($demandesenattente as $demande)
                            <tr>
                                <td>{{$demande->dateSoumission}}</td>
                                <td>{{$demande->Statut}}</td>
                                <td>{{$demande->provider->name}}</td>
                                <td>
                                    <a href="{{route('demandes.show',$demande->id)}}">   
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                        </svg>
                                    </a>
                                    
                
                                </td>
                            </tr>        
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Listes des demandes validées
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Date de soumission</th>
                                <th>Statut</th>
                                <th>Fournisseur</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                            @foreach ($demandesvalidees as $demande)
                            <tr>
                                <td>{{$demande->dateSoumission}}</td>
                                <td>{{$demande->Statut}}</td>
                                <td>{{$demande->provider->name}}</td>
                                <td>
                                    <a href="{{route('demandes.show',$demande->id)}}">   
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                        </svg>
                                    </a>
                                    
                
                                </td>
                            </tr>        
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>   
        </div>
        <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Listes des demandes rejetées
                </div>
                <div class="card-body">
                    <table id="datatablesSimple3">
                        <thead>
                            <tr>
                                <th>Date de soumission</th>
                                <th>Statut</th>
                                <th>Fournisseur</th>
                                <th>Détails</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                            @foreach ($demandesrejetees as $demande)
                            <tr>
                                <td>{{$demande->dateSoumission}}</td>
                                <td>{{$demande->Statut}}</td>
                                <td>{{$demande->provider->name}}</td>
                                <td>
                                    <a href="{{route('demandes.show',$demande->id)}}">   
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                        </svg>
                                    </a>
                                    
                
                                </td>
                            </tr>        
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection 