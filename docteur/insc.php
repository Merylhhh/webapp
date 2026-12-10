<?php
require_once __DIR__ . '/inscription_services.php';

$errnom = $errprenom = $errmail = $errpasswd = $messemail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
    $prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $motDePasse = is_string($_POST['passwd'] ?? null) ? $_POST['passwd'] : '';

    $nomEnregistre = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
    $prenomEnregistre = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');
    $errnom = $nom === '' || mb_strlen($nomEnregistre) > 100 ? 'Vérifiez la longueur du nom.' : '';
    $errprenom = $prenom === '' || mb_strlen($prenomEnregistre) > 100 ? 'Vérifiez la longueur du prénom.' : '';
    $errmail = !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150
        ? 'Saisissez une adresse e-mail valide.' : '';
    $errpasswd = mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72 || str_contains($motDePasse, chr(0))
        ? 'Choisissez un mot de passe de 8 caractères minimum et de 72 octets maximum.' : '';

    if ($errnom === '' && $errprenom === '' && $errmail === '' && $errpasswd === '') {
        session_start();
        try {
            $db = connexionInscription();
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $req = $db->prepare("INSERT INTO utilisateur
                (nom, prenom, passwd, email, image, telephone, adresse, specialite,
                 specialite2, specialite3, commentaire, ville, dom, checktel, checkemail)
                SELECT ?, ?, ?, ?, 'no-image.jpg', '', '', '', '', '', '', '', '', 0, 0
                FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM utilisateur WHERE email = ?)");
            $req->execute([$nomEnregistre, $prenomEnregistre, $hash, $email, $email]);
            if ($req->rowCount() === 0) {
                $messemail = 'Un compte existe déjà pour cette adresse.';
            } else {
                session_regenerate_id(true);
                unset($_SESSION['inscription']);
                $_SESSION['email'] = $email;
                $_SESSION['passwd'] = $hash;
                header('Location: remplir.php', true, 303);
                exit;
            }
        } catch (PDOException $e) {
            error_log('Inscription SDoc (MySQL) : ' . $e->getMessage());
            $messemail = 'Impossible de créer le compte. Réessayez dans un instant.';
        }
    }
}

/* Ancienne inscription avec verification du medecin et envoi par e-mail.
<?php
require_once __DIR__ . '/inscription_services.php';

$errnom = $errprenom = $errmail = $messemail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = mb_strtolower(trim(is_string($_POST['nom'] ?? null) ? $_POST['nom'] : ''), 'UTF-8');
    $prenom = mb_strtolower(trim(is_string($_POST['prenom'] ?? null) ? $_POST['prenom'] : ''), 'UTF-8');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');

    $errnom = $nom === '' ? 'Veuillez saisir votre nom.' : '';
    $errprenom = $prenom === '' ? 'Veuillez saisir votre prénom.' : '';
    $errmail = !filter_var($email, FILTER_VALIDATE_EMAIL) ? 'Veuillez saisir une adresse e-mail valide.' : '';

    if ($errnom === '' && $errprenom === '' && $errmail === '') {
        session_start();
        unset($_SESSION['inscription']);
        try {
            $db = connexionInscription();
            $compte = $db->prepare('SELECT 1 FROM utilisateur WHERE email = ?');
            $compte->execute([$email]);
            $medecin = $db->prepare('SELECT email FROM verifier WHERE nom = ? AND prenom = ? AND email = ?');
            $medecin->execute([$nom, $prenom, $email]);
            $adresseVerifiee = $medecin->fetchColumn();

            if ($compte->fetchColumn()) {
                $messemail = 'Un compte existe déjà pour cette adresse.';
            } elseif (!$adresseVerifiee) {
                $messemail = 'Ces informations ne correspondent à aucun médecin autorisé.';
            } else {
                $motDePasse = bin2hex(random_bytes(12));
                envoyerMotDePasseInscription($adresseVerifiee, $motDePasse);
                session_regenerate_id(true);
                $_SESSION['inscription'] = [
                    'email' => $adresseVerifiee,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'passwd' => password_hash($motDePasse, PASSWORD_DEFAULT),
                    'expiration' => time() + 900,
                    'tentatives' => 0,
                ];
                header('Location: continuer.php', true, 303);
                exit;
            }
        } catch (PDOException $e) {
            error_log('Inscription SDoc (MySQL) : ' . $e->getMessage());
            $messemail = 'La base de données est indisponible. Réessayez dans un instant.';
        } catch (Exception $e) {
            error_log('Inscription SDoc (SMTP) : ' . $e->getMessage());
            $messemail = 'Impossible d’envoyer le mot de passe par e-mail. Réessayez dans un instant.';
        }
    }
}
?>


*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>s'inscrire</title>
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
            padding: 2% 6%;
        }
        
        h2{
            color: red;
            font-weight: bold;
            margin-top: 2%;
            margin-bottom: 2%;
            text-align:center;
        }  

        .form-control{
            height: 45px;
            margin-top: 3%;
        }
        .pere{
            display: flex;
            flex-direction: column;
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
        .flx .btn:hover{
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
        .flx{
            display:flex;
            flex-direction:column;
            align-items:center;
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
    <form  method="POST" >
        <p class="err" role="status"><?php echo htmlspecialchars($messemail, ENT_QUOTES, "UTF-8"); ?></p> 
        <div class="col-md-6 mx-auto">
            <h2> S'inscrire :</h2>
            <?php  echo "<span class='err'>$errnom</span>"; ?>
            <div class="mb-3">
                <input type="text" class="form-control" id="exampleInputNom" name="nom" placeholder="Nom">
            </div>
             <?php  echo "<span class='err'> $errprenom </span>" ; ?>
             <div class="mb-3">
                <input type="text" class="form-control" id="exampleInputPrenom" name="prenom" placeholder="Prenom">
            </div>
            <?php  echo "<span class='err'> $errmail </span>" ; ?> 
            <div class="mb-3">
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Email">
            </div>
            <p class="err"><?php echo $errpasswd; ?></p>
            <div class="mb-3">
                <input type="password" class="form-control" name="passwd" placeholder="Mot de passe"
                    aria-label="Mot de passe" autocomplete="new-password" minlength="8" required>
            </div>
            <div class="flx">
            <a href="authentification.php">J'ai deja un compte</a><br>
            <input type="submit" name="subm" value="s'inscrire" class="btn btn-light">
            </div>
        </div>
    </form>
                
</body>
</html>