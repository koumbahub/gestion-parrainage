@extends('partials/master')

@section('contenu')

<div class="container-fluid px-4">

    <h2 class="mt-4">Accueil</h2>

    <ol class="breadcrumb mb-4">
        @if(Auth::check())
            <li class="breadcrumb-item active">{{ Auth::user()->name }}</li>
        @else
            <li class="breadcrumb-item active">Utilisateur non connecté</li>
        @endif
    </ol>
    @if (Auth::check() && Auth::user()->role == 'candidat')
    <div class="row">
        <div class="col-12">
            <span class="display-6">Bienvenue sur l'application gestion des parrainages de candidature d'elections présidentielles pour le Sénégal!</span>
            <p></p>
            <p>Cette plateforme permet de gérer les parrainages des candidatures à l'élection présidentielle en facilitant le processus de validation et de suivi des parrains.</p>
            <p>L'objectif de cette plateforme est de faciliter.</p>
            <p>Les principales fonctionnalités sont :</p>
            <ul style="text-align: left; display: inline-block; margin: 0 auto;">
                <li>1</li>
                <li>2</li>
                <li>3</li>
                <li>4</li>
            </ul> 
        </div>
    </div>
    @else
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Nombre de founisseurs partenaires
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="/candidats/index">{{$nombredecandidats}}</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Nombre de parrainages
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">{{$nombredeparrainages}}</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Nombre de demandes d'agrement accordées
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">{{$nombreagrementsaccordes}}</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">Nombre de demandes d'agrement rejetées
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">{{$nombreagrementsrejetes}}</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @endif
</div>
@endsection