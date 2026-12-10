<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ='stylesheet'href='../../bootstrap/css/bootstrap.css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>RechercheParNom</title>
    <style>
        nav {
            margin-top: 1.5%;
            margin-bottom: 3%;
        }
        body{
            /* background: linear-gradient(to right, black, DarkOrange); */
            color:white;
            min-height: 96vh;
            background-image: url('../../images/aa.jpg');
            background-size:cover;
        }
        .container-fluid {
            margin:1px 80px;
        }
        .container{
            display:flex;
            flex-direction:column;
            /* align-items: center;  */
            font-family: Verdana, Arial, Helvetica, sans-serif;
            
        }
        .logo{
            display: flex;
            align-items: center;
        }
         footer{
            background-color: white;
            display:flex;
            flex-direction: column;
            align-items: center;
            color:black;
        }
        form{
            margin-top: 5%;
        }
        div .form-control{
            background-color: white;
        }
        .input-group{
            width:75%;
            margin:auto;
        }
        h6{
            margin:6% 15%;
            color:red;
        }
        form .btn{
            color:white;
            margin-left:13%;
        }
        form .input-group{
            display:flex;
            flex-direction:column;
        }
        .mb-1 input{
            height:52px;
            margin-bottom: -17px;
        }
        .mb-3 select{
            height:53px;
        }
        .mb-1 select{
            height:50px;
            width:75%;
            margin:auto;
        }
    </style>
</head>
<body>
    <nav class='navbar navbar-expand-lg bg-light'>
        <div class='container-fluid'>
            <div class='logo'>
                <img src='../../images/logo-no-background.png' alt='sdoc' width='40' height='24'>
                <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
            </div>
            <div class="associer">
            <a class='btn btn-primary' href='../../sdoc.php'><i class='fa fa-home'></i>Home</a>
            <a class='btn btn-primary' href='../choix.php'><i class='fa fa-undo'></i>Choix</a> 
            </div>    
        </div>
    </nav>
    <div class="container">
        <form method="post" action="rechercheNomPhp.php">
        <div class="input-group">
        <div class="mb-1">
            <input type="search" class="form-control rounded" placeholder="chercher un nom"  name="nom" /> 
            <br /><br />  
        </div> 
        <div class="mb-3">
            <select class="form-select" aria-label="Default select example" name="ville" value="ville">
                <option value="">ville</option>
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
            </select></div>/><br />
        </div>
        <div class="mb-1">
        <select class="form-select" aria-label="Default select example" name="spec">
            <option value="">specialite</option>
            <option value="générale" >Générale</option>
            <option value="addictologie" >Addictologie</option>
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
        </select></div>/><br />
        <div class="mb-3">
            <input  type="submit" class="btn btn-primary" value="chercher" name="search"><br> 
        </div>
        <!-- <h6><b><p align="center">cette fonctionnalité vous permettras de retrouver votre médecin avec son nom ou prénom</p></b></h6> -->
        </form>
    </div>
    <footer style="position:absolute;bottom:0;left:0;width:100%;text-align:center;">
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