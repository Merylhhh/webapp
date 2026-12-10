<?php
// header('Location: lah2.php'); //rediriger la page vers lah2.php
// exit(1);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel ='stylesheet'href='bootstrap/css/bootstrap.css'>
    <script src="bootstrap/js/bootstrap.js"></script>
    <style>
        .liProfil{
            font-size: 20px;
            line-height: 52px;
        }
        .sp{
                color:blue;
            }
            .logo{
                margin:1% 2%;
            }
            nav div{
                background-color: gray;
            }
    </style>
    
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="images/logo-no-background.png" alt="sdoc" width="40" height="24">
                <a class="navbar-brand" href="#"><span class="sp">S</span>Doc</a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="btn btn-primary" href="#"><i class="fa fa-home"></i>Home</a>
        
        </div>
    </nav>

<div class="d-flex flex-column justify-content-center">
    <div class="d-flex flex-row justify-content-center align-items-center" style="margin-top:50px; margin-bottom: 20px;">
        <div class="d-flex flex-column align-items-center">
          <img src="" alt="doctor" width="260">
        </div>
        <ul>
            <li class="liProfil"><b>Nom :</b></li> 
            <li class="liProfil"><b>Prenom :</b> </li>
            <li class="liProfil"><b>Localisation :</b></li>
            <li class="liProfil"><b>Téléphone :</b></li>
            <li class="liProfil"><b>Specialité :</b> </li>
            <li class="liProfil"><b>Email :</b> </li>
            <a href="javascript:void(0)"  class="btn btn-primary" style="padding: 5px 50px;" onclick="" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class="far fa-edit"></i>
                Modifier Mes Infos
            </a>
        </ul>
    </div>
     <footer class="card-footer" style="position:absolute;bottom:0;left:0;width:100%;text-align:center;">
        <a href="#" class="fa fa-facebook"></a>
        <a href="#" class="fa fa-instagram"></a>
        <a href="#" class="fa fa-twitter"></a><br>
        <small>
            <span class="font-weight-bold">Copyright &copy; <script>document.write(new Date().getFullYear());</script> :</span> 
            Search Doctor
        </small>
    </footer>


<!-- /////////////////////////////modal modifier/////////////////////////////////////////// -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modifier votre profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="">
            <input type="text" name="nom" placeholder="nom"><br>
            <input type="text" name="prenom" placeholder="prenom"><br>
            <input type="submit" name="sub" value="Modifier"><br>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-primary">Enregistrer</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>




////////////////////////////////////////////////////////////////////////////////
<?php
echo "hhhiiii";
if(isset($_POST['sub'])){
    
    // Étape 1 : Établir une connexion à la base de données
    
    require_once __DIR__ . '/../database.php';
    $conn = sdocMysqli();
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        die("Connexion échouée: " . $conn->connect_error);
    }
    
    // Étape 2 : Récupérer les informations actuelles du profil à partir de la base de données
    $id_profil = $_GET['id'];
    $sql = "SELECT * FROM utilisateur WHERE id = '$id_profil'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    
        // // Étape 3 : Afficher les informations actuelles du profil dans un formulaire HTML
        // echo "<form action='modifier_profil.php' method='post'>";
        // echo "Nom: <input type='text' name='nom' value='" . $row['nom'] . "'><br>";
        // echo "Prénom: <input type='text' name='prenom' value='" . $row['prenom'] . "'><br>";
        // //echo "Email: <input type='email' name='email' value='" . $row['email'] . "'><br>";
        // echo "<input type='hidden' name='id' value='" . $id_profil . "'>";
        // echo "<input type='submit' value='Modifier'>";
        // echo "</form>";
    } else {
        echo "Profil non trouvé.";
    }
    
    // Étape 5 : Récupérer les nouvelles informations du profil soumises par l'utilisateur à partir du formulaire HTML
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        //$email = $_POST['email'];
        $id_profil = $_POST['id'];
    
        // Étape 6 : Valider les données soumises pour s'assurer qu'elles sont correctes et sécurisées
    echo "ssss";
       // Étape 7 : Si les données soumises sont valides, mettre à jour les informations du profil dans la base de données
    $sql = "UPDATE utilisateur SET nom='$nom', prenom='$prenom' WHERE id='$id_profil'";
    
    if ($conn->query($sql) === TRUE) {
        echo "Le profil a été mis à jour avec succès.";
        
        // Étape 8 : Rediriger l'utilisateur vers la page de profil mise à jour
        header("Location: profil.php");
    } else {
        echo "Erreur lors de la modification du profil: " . $conn->error;
    }
    
    // Étape 9 : Fermer la connexion à la base de données
    $conn->close();
    }
    }
    ?>