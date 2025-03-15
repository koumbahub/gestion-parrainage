<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title> GESTION DES PARRAINAGES DE CANDIDATURE 
        D’ELECTIONS PRESIDENTIELLES POUR LE SENEGAL </title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{asset('template/contenu/css/styles.css')}}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="/">
                <img src="{{asset('LOGO_FINAL.jpg')}}" alt="" width="120px">
            </a>
            <!-- Sidebar Toggle-->
            <!-- <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button> -->
            <!-- Navbar-->
            <div class=" ms-auto ">
               
            </div>
        </nav>
        <div class="layoutSidenav container">
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4" style="margin-top:90px;">
                        <div class="text-end ">
                            <p>Vous avez dejà un compte? <a href="{{route('login')}}" class="link-success" >Connectez-vous ici</a></p>
                        </div>
                        <div class="card-header text-center">
                            <h4>Formulaire d'inscription</h4>
                        </div>
                        @if($message=Session::get('message'))
                        <span class="alert alert-success" role="alert">{{$message}}</span>
                        @endif
                        <form action="/candidats/store" method="post" enctype="multipart/form-data" action="{{ route('register') }}"> 
                            @csrf
                                <div">
                                    <div class="card mb-4 mt-5">
                                        <div class="card-header">
                                            <i class="fas fa-table me-1"></i>
                                            Créer un nouveau candidat
                                        </div>

                                                @if (session('message'))
                                                    <div class="alert alert-success">
                                                        {{ session('message') }}
                                                    </div>
                                                @endif

                                                @if ($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul>
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif

                                        <div class="card-body">
                                                <div class="mb-3 row">
                                                    <label for="inputUser" class="col-sm-2 col-form-label">Nom</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="text" name="name" class="form-control" id="inputUser" value="{{ old('name') }}" required>
                                                        @error('name')
                                                            <div class="text-danger">{{$message }}</div>
                                                        @enderror
                                                    </div>

                                                    <label for="inputUser" class="col-sm-2 col-form-label">Prenom</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="text" name="prenom" class="form-control" id="inputUser" value="{{ old('prenom') }}" required>
                                                        @error('prenom')
                                                            <div class="text-danger">{{$message }}</div>
                                                        @enderror
                                                        
                                                    </div>
                                                
                                                    <label for="inputCandidat" class="col-sm-2 col-form-label">CIN</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="text" name="numero_cin" class="form-control" id="inputCandidat" value="{{ old('numero_cin') }}" required>
                                                    </div>

                                                    <label for="inputCandidat" class="col-sm-2 col-form-label">Numéro élécteur</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="text" name="numero_electeur" class="form-control" id="inputCandidat" value="{{ old('numero_electeur') }}" >
                                                    </div>

                                                    <label for="inputCandidat" class="col-sm-2 col-form-label">Date naissance</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="date" name="date_naissance" class="form-control" id="inputCandidat" value="{{ old('date_naissance') }}" required>
                                                        @error('date_naissance')
                                                            <div class="text-danger">{{$message }}</div>
                                                        @enderror
                                                    </div>

                                                    <label for="inputCandidat" class="col-sm-2 col-form-label">Lieu naissance</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="input" name="lieu_naissance" class="form-control" id="inputCandidat" value="{{ old('lieu_naissance') }}">
                                                        
                                                    </div>

                                                    <label for="inputUser" class="col-sm-2 col-form-label">Email</label>
                                                    <div class="col-sm-10 mb-3">
                                                        <input type="email" name="email" class="form-control" id="inputUser" value="{{ old('email') }}"required>
                                                    </div>

                                                    <!-- Choisir le rôle -->
                                                    <div class="mb-3 row">
                                                        <label for="role" class="col-sm-2 col-form-label">Rôle :</label>
                                                        <div class="col-sm-10">
                                                            <select id="role" name="role" class="form-control" onchange="toggleFields()">
                                                                <option value="electeur" {{ old('role') == 'electeur' ? 'selected' : '' }}>Électeur</option>
                                                                <option value="candidat" {{ old('role') == 'candidat' ? 'selected' : '' }}>Candidat</option>
                                                            </select>
                                                            @error('role')
                                                                <div class="text-danger mt-2">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>


                                                    


                                                    <!-- Champs spécifiques au candidat -->
                                                    <div id='candidat-fields'>
                                            
                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">Tel</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="text" name="telephone" class="form-control" id="inputCandidat" value="{{ old('telephone') }}">
                                                        </div>

                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">Parti</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="text" name="parti" class="form-control" id="inputCandidat" value="{{ old('parti') }}">
                                                        </div>


                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">Slogan</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="text" name="slogan" class="form-control" id="inputCandidat" value="{{ old('slogan') }}">
                                                        </div>
                                                        
                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">Photo</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="file" name="photo" class="form-control" id="inputCandidat" value="{{ old('photo') }}" accept="image/*">
                                                            @error('photo')
                                                                <div class="text-danger">{{$message }}</div>
                                                            @enderror
                                                        </div>

                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">Couleurs</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="text" name="couleurs" class="form-control" id="inputCandidat" value="{{ old('couleurs') }}">
                                                        </div>
                                                        
                                                        <label for="inputCandidat" class="col-sm-2 col-form-label">URL</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="url" name="url" class="form-control" id="inputCandidat" value="{{ old('url') }}">
                                                        </div>
                                                    </div>

                                                    <!-- Champs spécifiques à l'électeur -->
                                                    <div id="electeur-fields" >
                                                            
                                                        

                                                        <label for="inputElecteur" class="col-sm-2 col-form-label">Sexe</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <select name="sexe" class="form-control" id="inputElecteur" required>
                                                                <option value="masculin">Masculin</option>
                                                                <option value="féminin">Féminin</option>
                                                            
                                                            </select>
                                                        </div>


                                                        <label for="inputElecteur" class="col-sm-2 col-form-label">Adresse</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="text" name="adresse" class="form-control" id="inputElecteur" value="{{ old('adresse') }}"required>
                                                        </div>

                                                        
                                                        <label for="inputElecteur" class="col-sm-2 col-form-label">Bureau de vote</label>
                                                        <div class="col-sm-10 mb-3">
                                                            <input type="input" name="bureau_vote" class="form-control" id="inputElecteur" value="{{ old('bureau_vote') }}">
                                                            
                                                        </div>

                                                    </div>

                                                </div>
                                        </div>
                                    </div> 
                                </div> 

                                <div class='text-center'>
                                    <button type="submit" class="btn btn-success">S'inscrire</button>
                                </div>
                        </form>
                    </div>    
                </main>    
            </div>
        </div>
        <script>
            function toggleFields() {
                var role = document.getElementById('role').value;

                if (role === 'candidat') {
                    document.getElementById('candidat-fields').style.display = 'block';
                    document.getElementById('electeur-fields').style.display = 'none';
                } else {
                    document.getElementById('candidat-fields').style.display = 'none';
                    document.getElementById('electeur-fields').style.display = 'block';
                }
            }

            // Activer le bon formulaire par défaut si un rôle est sélectionné
            toggleFields();
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('template/contenu/js/scripts.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('template/contenu/assets/demo/chart-area-demo.js')}}"></script>
        <script src="{{asset('template/contenu/assets/demo/chart-bar-demo.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('template/contenu/js/datatables-simple-demo.js')}}"></script>
    </body>
</html>