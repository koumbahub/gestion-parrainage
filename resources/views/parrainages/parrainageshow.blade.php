<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bordereau</title>
</head>
<style>
    .class-border_col{
        border: 1px solid black;
        border-collapse: collapse;
        width :100%;
    }
</style>
<body>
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
    
       <p style="text-align:center;"> {{$agrement->numero}}</p>

     
        <h3>
            Objet : Accusé de réception 
        </h3>   
        <h3>
            Référence : V/L en date du {{$agrement->dateValidation}}
        </h3> 
        <p>J'accuse réception de votre lettre par laquelle vous sollicitez un agrément auprès de la Direction des Systèmes d'Information de la Direction générale du Budget.</p> 
        <p>J'ai bien noté votre intérêt à travailler avec mes services et vous remercie vivement de cette marque de considération.</p> 
        <p>Après avoir soigneusement étudié votre demande, j'ai le plaisir de vous annoncer que nous vous comptons parmi nos potentiels partenaires dans les domaines suivants :</p>
        <ul>
            @foreach($agrement->demande->provider->services as $service)
            <li>{{$service->nom}}</li>
            @endforeach
        </ul>
        <p>En retour, voudrais-je vous remercier de l'intérêt que vous accordez à notre structure, et vous informe par la même occasion que votre entreprise est agréée et enregistrée dans nos registres sous le numéro
            <span style="color:red;">{{$agrement ->numero}}</span>
        </p>
        <br>
        <br>
        <br>
        <br>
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
            <td>De {{$agrement->demande->provider->name}}</td>
        </tr>
        <tr>
            <td>{{$agrement->demande->provider->adresse}}</td>
        </tr>
        <tr>
            <td>Tél: {{$agrement->demande->provider->tel}}</td>
        </tr>
        <tr>
            <td>Email: {{$agrement->demande->provider->email}}</td>
        </tr>
        <tr>
            <td>Dakar/</td>
        </tr>
    </table>    
           
        
</body>
</html>