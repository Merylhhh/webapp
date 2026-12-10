<?php


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
    <script src='../bootstrap/js/bootstrap.js'></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
          body{
            /* background: linear-gradient(to right, black, orange); */
            color:white;
            min-height: 96vh;
            background-image: url('../images/aa.jpg');
            background-size:cover;
        }
        h5{
            margin-bottom:8%;
            color:blue;
            font-weight: bold;
        }
        .btns{
            display:flex;
            flex-direction:column;
            width:50%;
            height:30%;
            padding:2% 2%;
            margin-top: -45px ;
        }
        .btns a{
            text-decoration:none;
            margin:3% 4%;
            background-color: white;
            color:black;
            padding:3% 3%;
            border:2px solid black;
            border-radius:6px ;
        }
        .btns a:hover{
            background-color: blue;
            color:white; 
            border:black solid 2px; 
        }
        nav {
            margin-top: 1.5%;
            margin-bottom: 3%;
        }
        .logo{
            display: flex;
            align-items: center;
        }
        .container{
            display:flex;
            flex-direction:column;
            align-items: center;
            margin-top:10%;
            font-family: Verdana, Arial, Helvetica, sans-serif;
        }
        footer{
            background-color: white;
            display:flex;
            flex-direction: column;
            align-items: center;
            color:black;
        }
        .container-fluid {
            margin:1px 80px;
        }
        .recherche{
            text-align:center; 
            font-size:30px;
            margin-top:-70px;
            margin-bottom: 2%;
            color:red;
        }

    </style>
    
    
</head>
<body>
    <nav class='navbar navbar-expand-lg bg-light'>
        <div class='container-fluid'>
            <div class='logo'>
                <img src='../images/logo-no-background.png' alt='sdoc' width='40' height='24'>
                <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
            </div>
            <a class='btn btn-primary' href='../sdoc.php'><i class='fa fa-home'></i>Home</a>   
        </div>
    </nav>
    <div class="container">
        <h5>SDoc existe toujours pour répondre à vos questions selon vos besoins</h5>
        <div class="recherche" >Recherche :</div>
        <div class="btns">
            <a href="nom.php" class="bouton">Un médecin spécialiste ou Généraliste</a>
            <a href="dom/nom.php" class="bouton">Un médecin fait des visites à domicile</a>
        </div>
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