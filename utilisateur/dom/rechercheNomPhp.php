<?php 
    $errnom = $bdnom = $bdprenom = $bdspecialite = $bdville = '';

    function test_input($data) {
        $data = trim($data); //Supprimer les caractères inutiles
        $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
        $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
        return $data;
    }

    if (isset($_POST['search'])) {
        if (!empty($_POST['nom']) || !empty($_POST['ville']) || !empty($_POST['spec']) ) {
            $nom = test_input($_POST['nom']);
            $ville = test_input($_POST['ville']);
            $spec = test_input($_POST['spec']);
            // if (!preg_match("/[a-z]/i", $nom)) {
            //     $errnom = "Le champ ne peut contenir que des lettres et des espaces";
            // } 
                // Connexion à la base de données
                require_once __DIR__ . '/../../database.php';
                $conn = sdocMysqli();

                // Vérification de la connexion
                if ($conn->connect_error) {
                    die("Echec de connexion: " . $conn->connect_error);
                }

                // Requete de recherche dans la base de donnees
                
                $sql = "SELECT * FROM utilisateur WHERE (nom LIKE CONCAT('%', ?, '%') OR prenom LIKE CONCAT('%', ?, '%')) AND ville LIKE CONCAT('%', ?, '%') AND specialite LIKE CONCAT('%', ?, '%') AND dom='oui' ORDER BY nom";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $nom, $nom, $ville, $spec);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows == 0) {
                    $errnom = "aucun resultat pour ce nom ";
                }

                // Fermeture de la connexion
                $conn->close();
            }else {
            header('Location:nom.php');
            exit(1);
        }
        } 
    
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Resultats de la recherche</title>
        <link rel ='stylesheet' href='../../bootstrap/css/bootstrap.css'>
        <link rel="stylesheet" type="text/css" href="rechercheCss.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
        <style>
         nav {
            margin-top: 1.5%;
            margin-bottom: 3%;
        }
        .logo{
            display: flex;
            align-items: center;
        }
        body{
            /* background: linear-gradient(to right, black, DarkOrange); */
            color:white;
            min-height: 96vh;
            background-image: url('../../images/aa.jpg');
            background-size:cover;
            display:flex;
            flex-direction:column;
        }
        .container{
            align-items: center;
            font-family: Verdana, Arial, Helvetica, sans-serif;
        }
         footer{
            background-color: white;
            display:flex;
            flex-direction: column;
            align-items: center;
            color:black;
        }
        form .btn{
          margin-left:25%;
          color:red;
        }
        .container-fluid {
            margin:1px 80px;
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
              <a class='btn btn-primary' href='../../sdoc.php'><i class='fa fa-home'></i>Home</a>   
          </div>
      </nav>
      <div class="container">
        <table class="table table-light table-striped">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom Et Prenom</th>
                    <th scope="col">Ville</th>
                    <th scope="col">Specialite</th>
                    <th scope="col">Profil</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    if (empty($errnom) && isset($result)) {
                        $i = 0;

                        while ($row = $result->fetch_assoc()) {
                            $bdnom = strtoupper($row['nom']);
                            $bdprenom = ucfirst($row['prenom']);
                            $bdville = $row['ville'];
                            $bdspecialite = $row['specialite'];
                            $id_profil=$row['id'];
                            $i++;
                ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td><?php echo $bdnom . ' ' . $bdprenom; ?></td>
                    <td><?php echo $bdville; ?></td>
                    <td><?php echo $bdspecialite; ?></td>
                    <td ><form method="post" action="../profil.php"><input type="hidden" name="id" value="<?php echo $id_profil ; ?>"><input type="submit" value="Voir Profil" class="btn btn-primary" name="subm"></form></td>
                </tr>
                <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5'>$errnom</td></tr>";
                    }
                ?>
            </tbody> 
        </table>
        <a href="nom.php" class="btn btn-primary"> Ressayer</a>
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