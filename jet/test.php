
<?php
require_once __DIR__ . '/../database.php'; 
$bd= sdocPdo('verif_doc');
$bdnom =$bdprenom =$bdpaswd='';
if(isset($_POST['subm'])){
    if(!empty($_POST['nom'])&&!empty($_POST['prenom'])&&!empty($_POST['domaine'])&&!empty($_POST['tel'])&&!empty($_POST['adresse'])&&!empty($_POST['ville'])&&!empty($_POST['prix'])){
        $nom=htmlspecialchars($_POST['nom']);
        $prenom=htmlspecialchars($_POST['prenom']);
        $domaine=htmlspecialchars($_POST['domaine']);
        $tel=htmlspecialchars($_POST['tel']);
        $adresse=htmlspecialchars($_POST['adresse']);
        $ville=htmlspecialchars($_POST['ville']);
        $prix=htmlspecialchars($_POST['prix']);
        $paswd=htmlspecialchars($_POST['code']);

        $requet=$bd->prepare('SELECT nom,prenom,paswd FROM doc_users WHERE nom=? AND prenom=? AND paswd=?');
        $requet->execute(array($nom,$prenom,$paswd));
        while($ligne=$requet->fetch()){
            $bdnom=$ligne['nom'];
            $bdprenom=$ligne['prenom'];
            $bdpaswd=$ligne['paswd'];
        }

        if($bdpaswd!=$paswd){
            echo "mot de passe incorcte";
        }else{
            $req = $bd->prepare('UPDATE doc_users SET adresse=?, tel=?, prix_visi=?, domaine=?, ville=? WHERE nom=? AND prenom=? AND paswd=?');
            $req->execute(array($adresse, $tel, $prix, $domaine, $ville, $bdnom, $bdprenom, $bdpaswd));

        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>se connecter</title>
    <style>
        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Verdana, Geneva, Tahoma, sans-serif;
    scroll-behavior: smooth;
    }
        .container{
            background:linear-gradient(rgba(0, 0, 0, 0.258),rgba(0, 0, 0, 0.258)), url(images/Article-Academic-Health-Centers-927897070.jpg);
            min-height: 100vh;
            background-size: cover;      
            overflow: hidden; 
            display: flex;      
        }
        .marg{
            flex: 1;
            
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }
        input{
            border: 1px solid red;
            border-radius: 2px;
            font-size: 17px;
            color: blue;
            height: 6%;
            width: 50%;
        }
        h2{
            padding: 2%;
            color: blue;
        }
        .btn:hover{
            background-color: rgb(130, 45, 53);
            color: rgba(25, 25, 179, 0.66);
        }
        .addr{
            color:red;
            font-size:15px;
            
            background-color: green;
            margin-bottom:1%;
            margin-top:1%;
        }
    </style>

</head>
<body>
    <form  method="POST" action="test.php" >
        <div class="container">
            <div class="marg">
                <h2> Se connecter :</h2>
                <input type="text" name="nom" placeholder="votre nom"><br>
                <input type="text" name="prenom" placeholder="votre prenom"><br>
                <input type="text" name="domaine" placeholder="votre domaine"><br>
                <input type="text" name="tel" placeholder="votre numero de telephone"><br>
                <input type="text" name="adresse" placeholder="votre adresse"><br>
                <input type="text" name="ville" placeholder="votre ville"><br>
                <input type="text" name="prix" placeholder="le prix des visites"><br>
                <input type="password" name="code" placeholder="mot de passe"><br>
                <input type="submit" name="subm" value="envoyer" class="btn"><br>
                  
            </div>
        </div>


    </form>
</body>
</html>