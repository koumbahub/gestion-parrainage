@extends('partials/master')
@section('contenu')
<div class="container-fluid px-4">
    <h2 class="mt-4">Accueil</h2>
    <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">{{Auth::user()->name}}</li>
    </ol>
    @if(Auth::user()->role=='fournisseur')
    <div class="row">
        <div class="col">
            <span class="display-6">Bienvenue sur l'application Gestion des agréments de la DSI!</span>
            <p>Cette application vous permet de soumettre vos demandes d'agréments, de suivre leur statut, et de recevoir des notifications sur l'état de votre demande.</p>
            <p>L'objectif de cette plateforme est de faciliter et d'optimiser la gestion des demandes d'agréments pour les fournisseurs.</p>
            <p>Les principales fonctionnalités sont :</p>
            <ul style="text-align: left; display: inline-block; margin: 0 auto;">
                <li>Soumission de demandes d'agréments</li>
                <li>Suivi de l'état de la demande</li>
                <li>Notification automatique des changements de statut</li>
                <li>Génération et envoi d'agréments validés</li>
            </ul> 
        </div>
        <div class="col">
            <br>
            <br>
            <br>
            <br>
            <br>
            <img src="{{asset('logo-dgb.png')}}" >
        </div>
    </div>
    @else
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Nombre de founisseurs partenaires
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="/providers/index">{{$nombredefournisseurs}}</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Nombre de demandes d'agrement
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">{{$nombrededemandes}}</a>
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