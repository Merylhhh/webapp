<?php
require_once __DIR__ . '/../database.php';
function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
$errpasswd='';
if(isset($_POST['subm'])){
    if(!empty($_POST['passwd']) && !empty($_POST['newpasswd']) && !empty($_POST['newpasswd1'])){
        $passwd=test_input($_POST['passwd']);
        $newpasswd=test_input($_POST['newpasswd']);
        $newpasswd1=test_input($_POST['newpasswd1']);
        session_start();
        $bdpasswd = $_SESSION['passwd'];
        $email = $_SESSION['email'];
        $_SESSION['newpwd']=$newpasswd;
        if(password_verify($passwd, $bdpasswd)){
            if($newpasswd==$newpasswd1){
                $newpasswd = password_hash($newpasswd, PASSWORD_DEFAULT);// mot de passe crypter
                $nbd= sdocPdo();
                $req = $nbd->prepare('UPDATE utilisateur SET passwd= ? WHERE passwd=? AND email=?');
                $req->execute(array($newpasswd,$bdpasswd,$email));
               // echo "<script> alert('mise à jour du mot de passe effectuer avec succes');</script>";
                $_SESSION['passwd']=$newpasswd;
                echo "<script> 
                alert('mise à jour du mot de passe effectuer avec succes'); 
                window.location.href = 'profil.php';
                </script>";
                exit(1);
            }else{
                echo "<script> alert('verifier vos donnees');</script>";
                
            }
        }else{
            $errpasswd="<span>* saisir des informations correctes</span>";
        }
    }else{
        echo "<script> alert('tout les champs sont obligatoires si vous voulez modifier votre mot de passe') ; </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mot de passe</title>
    <link rel ="stylesheet"href="../bootstrap/css/bootstrap.css">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
            background: red;
            color:blue;
        }
        .flx .btn{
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
        <div class="btns">
            <a class='btn btn-primary' href='../sdoc.php'><i class='fa fa-home'></i>Home</a>
        </div>         
        </div>
    </nav> 
    <form  method="POST" > 
        <div class="col-md-6 mx-auto">
            <h2>Modifier votre mot de passe :</h2> <br> 
            <?php echo $errpasswd ; ?>  
            <div class="mb-3">
                <input type="password" class="form-control"  name="passwd" placeholder="mot de passe actuel">
            </div>
            <div class="mb-3">
                <input type="password" class="form-control"  name="newpasswd" placeholder="nouveau mot de passe">
            </div>
            <div class="mb-3">
                <input type="password" class="form-control"  name="newpasswd1" placeholder="Retappez le nouveau mot de passe">
            </div>
            <div class="flx">
            <input type="submit" name="subm" value="Modifier le mot de passe" class="btn btn-light"><br>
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