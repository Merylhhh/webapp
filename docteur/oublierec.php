<?php
require_once __DIR__ . '/../database.php';
$errpasswd = $bdpasswd = $msg = $nom = $prenom = $passwd = $bdemail ='';

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
//$k=3;
session_start();
$bdpasswd = $_SESSION['passwd'];
$bdemail= $_SESSION['email'];

if (isset($_POST['subm'])) {
    if (empty($_POST['passwd'])) {
        $errpasswd = "*veuillez saisir votre mot de passe";
    } else {
        $passwd = test_input($_POST["passwd"]);
        // $nbd = sdocPdo();
        // $sql = $nbd->prepare('SELECT passwd FROM utilisateur WHERE email=?');
        // $sql->execute(array($email));
        // $bdpasswd = $sql->fetchColumn();

        if (!password_verify($passwd, $bdpasswd)) {
            $i = $_SESSION['attempt'] ?? 0;
            $i++;
            $_SESSION['attempt'] = $i;
            $k = 3 - $i;
            $msg="il vous reste $k tentative";
            echo "<script> 
                    alert('Mot de passe incorrect, veuillez copier le mot de passe depuis votre boîte e-mail.'); 
                  </script>";
            if ($i >= 3) {
                session_destroy();
                echo "<script> 
                        alert('Vous avez dépassé le nombre maximum de tentatives.'); 
                        window.location.href = '../sdoc.php';
                      </script>";
                exit(1);
            }
        } else {
            // Réinitialiser le nombre de tentatives
            unset($_SESSION['attempt']);
            $nbd = sdocPdo();
            $req = $nbd->prepare('SELECT id FROM utilisateur WHERE email=?');
            $req->execute(array( $bdemail));
            $id=$req->fetch();
            $d=$id['id'];
            echo $id;
            header("Location:profil.php?id=$d");
            exit(1);
        }
    }
    $nbd = NULL;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>continuer inscription</title>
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
        h5{
            color:blue;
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
            <h2>Continuer Votre inscription :</h2> <br>   
            <h5> veuillez saisir le mot de passe envoyé dans votre boite e-mail </h5>
            <h6><?php echo $msg ; ?></h6>
            <div class="mb-3">
                <input type="password" class="form-control"  name="passwd" placeholder="mot de passe">
            </div>
            <?php  echo "<span class='err'>$errpasswd</span>"; ?>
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