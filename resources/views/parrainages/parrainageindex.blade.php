<?php 
if($user->role=='fournisseur')
    {
    if ($user->demandes->count()>0){
        $parrainage=$user->demandes->last()->parrainage; 
    }    
    }?>
@extends('partials/master')
@section('contenu')
<div class="container-fluid px-4">
    <h3 class="mt-4">Agréments</h3>
    @if (Auth::user()->role=='fournisseur')
        @if (Auth::user()->demandes->where('Statut','=','Validée')->count()==0)
        <div>
            <div class="alert alert-danger" role="alert">
                Pas d'agrément disponible!
            </div>
        </div>
        
        @else
        <div class="text-end">
            <a href="{{route('parrainages.show', $parrainage->id)}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                </svg>
            </a>
        </div>

        <table width="100%">
            <tr>
                <td>REPUBLIQUE DU SENEGAL <img src="" alt=""></td>
                <td>MFB/DGB/DSI/Baf</td>
            </tr>

            <tr>
                <td>MINISTERE DES FINANCES</td>
            </tr> 

            <tr>
                <td>ET DU BUDGET</td>
            </tr>
            
            <tr>
                <td>
                    <div class="px-5 ms-xl-4">
                    <i class="fas fa-2x me-3 pt-5 mt-xl-4"></i>
                        <!-- <img src="{{asset('logo-dgb.png')}}" width="180px"> -->
                    </div>
                </td>
            </tr>
            <tr>
                <td>Direction des Systemes d'Information</td>
            </tr>
        </table>  
       <h2 style="text-align:center;">Le Directeur</h2>
    
       <p style="text-align:center;"> {{$user->demandes->last()->parrainage->numero}}</p>

     
        <h3>
            Objet : Accusé de réception 
        </h3>   
        <h3>
            Référence : V/L en date du {{$parrainage->dateValidation}}
        </h3> 
        <p>J'accuse réception de votre lettre par laquelle vous sollicitez un agrément auprès de la Direction des Systèmes d'Information de la Direction générale du Budget.</p> 
        <p>J'ai bien noté votre intérêt à travailler avec mes services et vous remercie vivement de cette marque de considération.</p> 
        <p>Après avoir soigneusement étudié votre demande, j'ai le plaisir de vous annoncer que nous vous comptons parmi nos potentiels partenaires dans les domaines suivants :</p>
        <ul>
            @foreach($parrainage->demande->provider->services as $service)
            <li>{{$service->nom}}</li>
            @endforeach
        </ul>
        <p>En retour, voudrais-je vous remercier de l'intérêt que vous accordez à notre structure, et vous informe par la même occasion que votre entreprise est agréée et enregistrée dans nos registres sous le numéro <span style="color:red;">{{$parrainage ->numero}}</span></p>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>

        <table width="100%">
            
            <tr>
                <td>A</td>
            </tr>
            <br>
            <tr>
                <td>Monsieur le Directeur</td>
            </tr>
            <tr>
                <td>De {{$parrainage->demande->provider->name}}</td>
            </tr>
            <tr>
                <td>{{$parrainage->demande->provider->adresse}}</td>
            </tr>
            <tr>
                <td>Tél: {{$parrainage->demande->provider->tel}}</td>
            </tr>
            <tr>
                <td>Email: {{$parrainage->demande->provider->email}}</td>
            </tr>
            <tr>
                <td>Dakar/</td>
            </tr>
        </table>    
        @endif       
    @else
    <ol class="breadcrumb mb-4">
    </ol>
   
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Listes des agréments
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Fournisseur</th>
                        <th>Date validation</th>
                        <th>Effectué par</th>
                        <th>Document</th>
                        
                    </tr>
                </thead>

                <tbody>
                    
                    @foreach ($parrainages as $parrainage)
                    <tr>
                        <td>{{$parrainage->numero}}</td>
                        <td>{{$parrainage->demande?$parrainage->demande->provider->name:''}}</td>
                        <td>{{$parrainage->dateValidation}}</td>
                        <td>{{$parrainage->demande?$parrainage->demande->agent->name:''}}</td>
                        <td>
                            <a href="{{route('parrainages.show', $parrainage->id)}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                            </svg>
                            </a>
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