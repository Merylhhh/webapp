<?php
require_once __DIR__ . '/../database.php';
$errmail = ''; // Initialiser la variable $errmail à une chaîne vide
$d = '';
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/html; charset=iso-8859-1';
function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
if(isset($_POST['subm'])) {
    if(!empty($_POST['email'])) {
        $email = test_input($_POST['email']);
        $nbd = sdocPdo(null, 'utf8');

        if($requete = $nbd->prepare('SELECT * FROM utilisateur WHERE email = ?')) {
            $requete->execute(array($email));
            $d = $requete->fetch();
        }
            if(is_array($d) && array_key_exists('email', $d)) {
                $k = $d['email'];
            } else {
                $k = false;
            }
            if(( $k == false)) {
                echo "<script> alert(' vous n\'avez pas de compte, veuillez s\'inscrire '); </script>";
            } else {
                $passwd=mt_rand(1000,10000);
                $message = "
                <html>
                <body>
                <div align='center'>
                <h4>Bienvenue a Search Doctor votre nouveau mot de passe est :<br /> $passwd </h4><br>
                </div>
                ";

                

                if( mail($email,"SDoc",$message,implode("\r\n", $headers))){
                    echo "<script>
                    alert('un nouveau mot de passe est envoyé à votre boite email');
                    </script>";
                    $passwd = password_hash($passwd, PASSWORD_DEFAULT);// mot de passe crypter
                    $req=$nbd->prepare('UPDATE utilisateur SET passwd=? WHERE email=? ');   
                    $req->execute(array($passwd,$email));
                    session_start();
                    $_SESSION['passwd']=$passwd;
                    $_SESSION['email']=$email;
                    header("Location: oublierec.php");
                    exit(1);
                }else echo "echec";
            $nbd=NULL;
           }
    } else {
        $errmail = "* Veuillez saisir votre email";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <title>Recuperation</title>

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
        .boutn{
            background-color: silver;
            color:blue;
            margin-bottom: 1.5%;
            border-radius: 5px;
        }
        .boutn:hover{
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
            
        }
        .flx .btn:hover{
            background-color: red;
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
        <div class="btns">
            <a class='btn btn-primary' href='authentification.php'><i class='fa fa-sign-out' aria-hidden='true'></i>Se connecter</a>
            <a class='btn btn-primary' href='../sdoc.php'><i class='fa fa-home'></i>Home</a>
        </div>         
        </div>
    </nav> 
    <form  method="POST" > 
        <div class="col-md-6 mx-auto">
            <h2> Recuperer le mot de passe :</h2>    
            <?php  echo "<span class='err'>$errmail</span>"; ?>
            <div class="mb-3">
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Email">

            </div>
            <div class="flx">
            <input type="submit" name="subm" value="Envoyer" class="btn btn-light"><br>
            </div>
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