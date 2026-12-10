<?php
require_once __DIR__ . '/../database.php';
$bdnom =$bdprenom =$bdpasswd=$selectValue=$anc='';
function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
if(isset($_POST['subm'])){
    if(!empty($_POST['spec'])&&!empty($_POST['adresse'])&&!empty($_POST['ville'])&&!empty($_POST['dom'])){
        $nbd= sdocPdo(); 
        $spec=$_POST["spec"];
        $spec2=$_POST["spec2"];
        $spec3=$_POST["spec3"];
        $tel=test_input($_POST["tel"]);
        $adresse=test_input($_POST["adresse"]);
        $comment=test_input($_POST["comment"]);
        $ville=test_input($_POST["ville"]);
        $dom=test_input($_POST["dom"]);
        session_start();
        $passwd=$_SESSION['passwd'] ;
        $email=$_SESSION['email'] ;
        
        
        $req = $nbd->prepare('UPDATE utilisateur SET adresse=?, telephone=?, commentaire=?,ville=?, dom=?,specialite=?,specialite2=?,specialite3=? WHERE passwd=? AND email=?');
        $req->execute(array($adresse, $tel, $comment, $ville ,$dom ,$spec,$spec2,$spec3, $passwd,$email));
        
 
        
        $nbd= NULL;
        echo "<script> 
                alert('vous etes bien inscrit !'); 
                window.location.href = 'photo.php';
                </script>";
                exit(1);
        
    }
    else{
        echo "<script>
        alert('attention, les champs ou il y a \(*\) sont obligatoires');
        </script>";
    }
}








?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ="stylesheet"href="../bootstrap/css/bootstrap.css">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css" integrity="sha512-mR/b5Y7FRsKqrYZou7uysnOdCIJib/7r5QeJMFvLNHNhtye3xJp1TdJVPLtetkukFn227nKpXD9OjUc09lx97Q==" crossorigin="anonymous"
    referrerpolicy="no-referrer" />         
    <title>Remplir</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            min-height: 100vh;
            background-image: url('../images/gren.jpg');
            background-size: cover;
        }
        form .col-md-6{
            width: 60%;
            margin: 5% 5%;
            color:red;
            font-weight:bold;
        }
        .sp{
            color:blue;
        }
        .logo{
            margin:1% 6%;
            display:flex;
            align-items: center;
        }
        nav{
            margin-top: 1.5%;
            margin-bottom: 3%;
        }
        nav div{
            background-color: white;
        }
        nav a{
            margin-right: 6%;
        }
        footer{
            background-color: white;
            display:flex;
            flex-direction: column;
            align-items: center;   
        }
        .btns{
            flex:1;
            display:flex;
            justify-content: flex-end;
        }
        .prg{
            color:red;
        }
        .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
            width: 100%;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js" integrity="sha512-FHZVRMUW9FsXobt+ONiix6Z0tIkxvQfxtCSirkKc5Sb4TKHmqq1dZa8DphF0XqKb3ldLu/wgMa8mT6uXiLlRlw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <nav class='navbar navbar-expand-lg bg-silver'>
        <div class='container-fluid'>
        <div class='logo'>
            <img src='../images/logo-no-background.png' alt='sdoc' width='40' height='24'>
            <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
        </div>
        <div class="btns">
            <a class='btn btn-primary' href='authentification.php'><i class='fa fa-sign-out' aria-hidden='true'></i>Se connecter</a>
            <a class='btn btn-primary' href='../sdoc.php'><i class='fa fa-home'></i>Home</a>
        </div>          
        </div>
    </nav> 
    <!-- <div class="prg"><p>*: champs obligatoire</p></div> -->
    <form method="post">
            
            <div class="col-md-6 mx-auto">
            <p>Ville :    *</p>
            <select class="form-select" aria-label="Default select example" name="ville">
                <option value="" >Ville</option>
                <option value="agadir" >Agadir</option>
                <option value="al laioun" >Al laioun</option>
                <option value="bouarfa" >Bouarfa</option>
                <option value="casablanca" >Casablanca</option>
                <option value="dakhla" >Dakhla</option>
                <option value="el hoceima" >El hoceima</option>
                <option value="fes" >Fes</option>
                <option value="figuig" >Figuig</option>
                <option value="guelmim" >Guelmim</option>
                <option value="jerada" >Jerada</option>
                <option value="kenitra" >Kenitra</option>
                <option value="laioun" >Laioun</option>
                <option value="marrackech" >Marrackech</option>
                <option value="nador" >Nador</option>
                <option value="oujda" >Oujda</option>
                <option value="rabat" >Rabat</option>
                <option value="safi" >Safi</option>
                <option value="tanger" >Tanger</option>
                <option value="youssofiya" >youssofiya</option>
                <option value="zagoura" >Zagoura</option>
            </select><br>
            <div class="mb-1">
            <p>Spécialité 1:   * </p> 
            <select class="form-select"  name="spec" id="my_select" >
                <option value=""  >Specialité 1</option>
                <option value="Générale" >Générale</option>
                <option value="Addictologie" >Addictologie</option>
                <option value="Biologie medicale" >Biologie medicale</option>
                <option value="Cardiologie" >Cardiologie</option>
                <option value="Dermatologie" >Dermatologie</option>
                <option value="Endocrinologie" >Endocrinologie</option>
                <option value="Génétique" >Génétique</option>
                <option value="Hématologie" >Hématologie</option>
                <option value="Infectiologie" >Infectiologie</option>
                <option value="Médecine interne" >Médecine interne</option>
                <option value="Neurologie" >Neurologie</option>
                <option value="Ongologie" >Ongologie</option>
                <option value="Psychiatrie" >Psychiatrie</option>
                <option value="Radiologie" >Radiologie</option>
                <option value="Santé public" >Santé public</option>
                <option value="Urologie" >Urologie</option>
                <option value="Vénérologie" >Vénérologie</option>
            </select>
        </div><br>
        <div class="mb-1">
        <p>Spécialité 2:    </p> 
            <select class="form-select"  name="spec2" id="my_select"  >
                <option value=""  >Specialité 2</option>
                <option value="Générale" >Générale</option>
                <option value="Addictologie" >Addictologie</option>
                <option value="Biologie medicale" >Biologie medicale</option>
                <option value="Cardiologie" >Cardiologie</option>
                <option value="Dermatologie" >Dermatologie</option>
                <option value="Endocrinologie" >Endocrinologie</option>
                <option value="Génétique" >Génétique</option>
                <option value="Hématologie" >Hématologie</option>
                <option value="Infectiologie" >Infectiologie</option>
                <option value="Médecine interne" >Médecine interne</option>
                <option value="Neurologie" >Neurologie</option>
                <option value="Ongologie" >Ongologie</option>
                <option value="Psychiatrie" >Psychiatrie</option>
                <option value="Radiologie" >Radiologie</option>
                <option value="Santé public" >Santé public</option>
                <option value="Urologie" >Urologie</option>
                <option value="Vénérologie" >Vénérologie</option>
            </select>
        </div><br>
        <div class="mb-1">
        <p>Spécialité 3:   </p> 
            <select class="form-select"  name="spec3" >
                <option value="" >Specialité 3</option>
                <option value="Générale" >Générale</option>
                <option value="Addictologie" >Addictologie</option>
                <option value="Biologie medicale" >Biologie medicale</option>
                <option value="Cardiologie" >Cardiologie</option>
                <option value="Dermatologie" >Dermatologie</option>
                <option value="Endocrinologie" >Endocrinologie</option>
                <option value="Génétique" >Génétique</option>
                <option value="Hématologie" >Hématologie</option>
                <option value="Infectiologie" >Infectiologie</option>
                <option value="Médecine interne" >Médecine interne</option>
                <option value="Neurologie" >Neurologie</option>
                <option value="Ongologie" >Ongologie</option>
                <option value="Psychiatrie" >Psychiatrie</option>
                <option value="Radiologie" >Radiologie</option>
                <option value="Santé public" >Santé public</option>
                <option value="Urologie" >Urologie</option>
                <option value="Vénérologie" >Vénérologie</option>
            </select>
        </div><br>
           <p>Consultations a domiciles : *</p>  
            <select class="form-select" aria-label="Default select example" name="dom">
                <option value="Non" selected>Non</option>
                <option value="Oui" >Oui</option>
            </select><br>
            <div class="mb-3">
                <label for="exampleInputTelephone" class="form-label">Numero de telephone :</label>
                <input type="text" class="form-control" id="exampleInputTelephone" name="tel">
            </div>
            <div class="mb-3">
                <label for="exampleInputAdresse" class="form-label">Adresse : *</label>
                <input type="text" class="form-control" id="exampleInputAdresse" name="adresse">
            </div>
            <div class="mb-3">
                <label for="exampleInputComment" class="form-label">Commentaire :</label>
                <input type="test" class="form-control" id="exampleInputComment" name="comment">
            </div>
            <button type="submit" class="btn btn-primary" name="subm">Suivant</button>
        </div>        
    </form>
    <footer >
        <div>
        <a href='#' class='fa fa-facebook'></a>
        <a href='#' class='fa fa-instagram'></a>
        <a href='#' class='fa fa-twitter'></a><br>
        </div>
        <small>
            <span class='font-weight-bold'>Copyright &copy; <script>document.write(new Date().getFullYear());</script> :</span> 
                        Search Doctor
        </small>
    </footer>
</body>
</html>