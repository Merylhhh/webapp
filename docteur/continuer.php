<?php
require_once __DIR__ . '/inscription_services.php';

session_start();
$inscription = $_SESSION['inscription'] ?? null;
if (!$inscription || $inscription['expiration'] <= time()) {
    unset($_SESSION['inscription']);
    header('Location: insc.php', true, 303);
    exit;
}

$errpasswd = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motDePasse = trim(is_string($_POST['passwd'] ?? null) ? $_POST['passwd'] : '');
    if ($motDePasse === '') {
        $errpasswd = 'Veuillez saisir le mot de passe reçu par e-mail.';
    } elseif (!password_verify($motDePasse, $inscription['passwd'])) {
        $restantes = 3 - ++$_SESSION['inscription']['tentatives'];
        if ($restantes <= 0) {
            unset($_SESSION['inscription']);
            header('Location: insc.php', true, 303);
            exit;
        }
        $errpasswd = "Mot de passe incorrect. Tentatives restantes : $restantes.";
    } else {
        try {
            $db = connexionInscription();
            $req = $db->prepare("INSERT INTO utilisateur
                (nom, prenom, passwd, email, image, telephone, adresse, specialite,
                 specialite2, specialite3, commentaire, ville, dom, checktel, checkemail)
                SELECT ?, ?, ?, ?, ?, '', '', '', '', '', '', '', '', 0, 1
                FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM utilisateur WHERE email = ?)");
            $req->execute([
                $inscription['nom'], $inscription['prenom'], $inscription['passwd'],
                $inscription['email'], 'no-image.jpg', $inscription['email'],
            ]);
            if ($req->rowCount() === 0) {
                unset($_SESSION['inscription']);
                header('Location: authentification.php', true, 303);
                exit;
            }
            session_regenerate_id(true);
            unset($_SESSION['inscription']);
            $_SESSION['email'] = $inscription['email'];
            $_SESSION['passwd'] = $inscription['passwd'];
            header('Location: remplir.php', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log('Confirmation SDoc (MySQL) : ' . $e->getMessage());
            $errpasswd = 'Impossible de créer le compte. Réessayez dans un instant.';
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
