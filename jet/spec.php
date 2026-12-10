<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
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
            background-image: url('../images/aa.jpg');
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
        div .form-control{
            background-color: white;
        }
        .input-group{
            width:75%;
            margin-left: 12%;
            margin-top:3%;

        }
        h6{
            margin:6% 15%;
            color:red;
        }
        form .btn{
            color:black;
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
        <form method="post" action="rechercheSpec.php">
        <div class="input-group">
            <input type="search" class="form-control rounded" placeholder="chercher un nom" aria-label="Search" aria-describedby="search-addon" name="spec" />
            <input  type="submit" class="btn btn-outline-primary" value="chercher" name="search2"><br> 
        </div>
        <h6><b align="center">cette fonctionnalité vous permettra de retrouver votre médecin avec sa specialité</b></h6>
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