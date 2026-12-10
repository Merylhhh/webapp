<?php
require_once __DIR__ . '/../database.php';
 $errmail=$errpasswd=$bdpasswd=$bdemail='';
 function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
    if(isset($_POST['subm'])){
        if(empty($_POST['email'])){
            $errmail="*veuillez saisir votre email";
        }
        if(empty($_POST['passwd'])){
            $errpasswd="*veuillez saisir votre password";
        }
        if(!(empty($_POST['email'])) && !empty($_POST['passwd'])){
            // $email= test_input($_POST["email"]);
            $email = trim($_POST["email"]);
            
            $passwd=test_input($_POST["passwd"]);
            
            $nbd= sdocPdo();
            $requet=$nbd->prepare('SELECT passwd,email FROM utilisateur WHERE (email= :email ) ');
            $requet->execute(array("email"=>$email));
            while($ligne=$requet->fetch()){
                $bdpasswd=$ligne['passwd'];
                $bdemail =$ligne['email'];
            }
            // if($email==$bdemail && password_verify($passwd, $bdpasswd)){
            if ($email === $bdemail && is_string($_POST['passwd']) &&
                (password_verify($_POST['passwd'], $bdpasswd) || password_verify($passwd, $bdpasswd))) {
            session_start();
            
            // Stockez les informations que vous souhaitez transmettre à la page profil.php dans la variable de session
            $_SESSION['passwd'] = $bdpasswd;
            $_SESSION['email'] = $email;
            
            header('Location: profil.php'); //rediriger la page vers profil.php
            exit(1);
            }else{
                $errpasswd=" * mot de passe ou email est incorrecte";
            }
        }
        $nbd= NULL;
    }


?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ="stylesheet"href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <title>Se connecter</title>

    <style>
        body{
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image: url('../images/gren.jpg');
        }
        nav{
            margin-top: 1.5%;
            margin-bottom: 3%;
            color: red;
            padding: 2% 6%;
        }
        
        h2{
            color: red;
            font-weight: bold;
            margin-top: 2%;
            margin-bottom: 2%;
            text-align:center;
        }  

        form{
            flex: 1;
        } 
        form a{
            text-decoration: none;
            color:blue;
            text-align:center;
            font-weight:bold;
        }
        form a:hover{
            color:red;
        }
        .flx input{
            background-color: white;
            color:blue;
            margin-bottom: 1.5%;
            border-radius: 5px;
        }
        .flx input:hover{
            background: red;
        }
        .err{
            color: red;
            margin-bottom:1%;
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
        }
        .form-control{
            height: 45px;
            margin-top: 3%;
        }
        .flx{
            display:flex;
            flex-direction:column;
            align-items:center;
            margin-top: 5%;
        }
        #a{
            color: blue;
        }
        #a:hover{
            background: red;
            border:none;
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
    <div class="card-body p-4 text-black">
    <form  method="POST" > 
        <div class="col-md-6 mx-auto">
            <h2> Se connecter :</h2>    
            
            <div class="mb-3">
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Email">
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" id="exampleInputPassword1" name="passwd" placeholder="Mot de passe">
            </div>
            <?php  echo "<span class='err'>$errpasswd</span>"; ?><br>
            <div class="flx">
            <a href="oublie.php">Mot de passe oublié</a><br>
            <input type="submit" name="subm" value="se connecter" class="btn"><br>
            <a href="insc.php" class="btn btn-light" id="a">S'inscrire</a><br>
            </div>
        </div>
    </form>
    </div>
                
    
</body>
</html>