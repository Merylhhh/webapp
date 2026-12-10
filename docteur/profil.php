<?php
require_once __DIR__ . '/../database.php';

$nbd= sdocPdo();
$bdemail=$bdnom=$bdprenom=$bdpasswd=$newpasswd='';
function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}

session_start();

// Accéder aux informations stockées dans la variable de session
$passwd = $_SESSION['passwd'];
$email = $_SESSION['email'];
$ctel=0;
$cemail=0;
        
$requet=$nbd->prepare('SELECT * FROM utilisateur WHERE (email= ? AND passwd= ? ) ');
$requet->execute(array($email,$passwd));
while($ligne=$requet->fetch()){
    $id_profil=$ligne['id'];
    $bdemail =$ligne['email'];
    $bdnom=$ligne['nom'];
    $bdprenom=$ligne['prenom'];
    $bdpasswd=$ligne['passwd'];
    $bdadresse=$ligne['adresse'];
    $bdtelephone=$ligne['telephone'];
    $bdspecialite=$ligne['specialite'];
    $bdspecialite2=$ligne['specialite2'];
    $bdspecialite3=$ligne['specialite3'];
    $bdcom=$ligne['commentaire'];
    $bdville=$ligne['ville'];
    $bddom=$ligne['dom'];
    $bdimg= $ligne['image']; 
    $ctel=$ligne['checktel'];    
    $cemail=$ligne['checkemail'];
 }
if (isset($_GET['id'])) {
     //echo "<script>alert('Mise à jour effectuée avec succès.')</script>";
    $id_profil = $_GET['id'];
    $id_profil=test_input($id_profil);
    $req = $nbd->prepare('SELECT * FROM utilisateur WHERE id = ?');
    $req->execute(array($id_profil));
    $ligne = $req->fetch();
    $bdemail =$ligne['email'];
    $bdnom=$ligne['nom'];
    $bdprenom=$ligne['prenom'];
    $bdpasswd=$ligne['passwd'];
    $bdadresse=$ligne['adresse'];
    $bdtelephone=$ligne['telephone'];
    $bdspecialite=$ligne['specialite'];
    $bdspecialite2=$ligne['specialite2'];
    $bdspecialite3=$ligne['specialite3'];
    $bdcom=$ligne['commentaire'];
    $bdville=$ligne['ville'];
    $bddom=$ligne['dom'];
    $bdimg= $ligne['image'];
    $ctel=$ligne['checktel'];    
    $cemail=$ligne['checkemail'];
}


$nbd=NULL;     
        
?>

<!DOCTYPE html>
<html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta http-equiv='X-UA-Compatible' content='IE=edge'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Profil</title>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
        <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
        <script src='../bootstrap/js/bootstrap.js'></script>
                
        <style>
            body{
                min-height: 100vh;
            background-image: url('../images/gren.jpg');
            
            }
            .liProfil{
                font-size: 20px;
                line-height: 52px;
                color:black;
            }
            .sp{
                color:blue;
             }
            .logo{
                margin:2px 100px;
                display:flex;
                align-items: center;
            }
            nav div{
                background-color: white;
            }
            .fa-edit{
                 color:black;
            }
            .fa-trash{
                 color:red;
            }
                        
            ul li{
                list-style:none;
                color: white;
            }
            #dropdownMenuButton1{
                 margin-right:100px;
            }
            ul li b{
                color:blue;
            }
            .upload img{
            border-radius: 50%;
            border: 8px solid #DCDCDC;
            }
            form{
                margin-right:10%;
            }
            .upload{
            width: 125px;
            position: relative;
            margin: auto;
            }
            .upload .round{
            position: absolute;
            bottom: 0;
            right: 0;
            background: #00B4FF;
            width: 32px;
            height: 32px;
            line-height: 33px;
            text-align: center;
            border-radius: 50%;
            overflow: hidden;
            }

            .upload .round input[type = "file"]{
            position: absolute;
            transform: scale(2);
            opacity: 0;
            }

            input[type=file]::-webkit-file-upload-button{
                cursor: pointer;
            }
            
                  
        </style>
    </head>
    <body >
        <nav class='navbar navbar-expand-lg bg-light'>
            <div class='container-fluid'>
                <div class='logo'>
                    <img src='../images/logo-no-background.png' alt='sdoc' width='40' height='24'>
                     <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
                </div>
                <div class='flx'>
                    <div class='dropdown' >
                        <button class='btn btn-primary dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false' >
                                Services
                        </button>
                        <ul class='dropdown-menu' aria-labelledby='dropdownMenuButton1' >
                            <li><a class='dropdown-item' href='../sdoc.php'><i class='fa fa-home'></i>Home</a></li>
                            <li><a class='dropdown-item' href='mdp.php'><i class='fa fa-edit'></i>Modifier mot de passe</a></li>
                            <li><a class='dropdown-item' href='confident.php'><i class='fa fa-eye'></i>visibilité</a></li>
                            <!-- <li><a class='dropdown-item' href='localisation.php'><i class='fa fa-eye'></i>visibilité</a></li> -->
                            <li><a class='dropdown-item' href='deconnec.php'><i class='fa fa-sign-out' aria-hidden='true'></i>Deconnexion</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
<!-- ////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- .///////////////////////////////////////////////////////////////////////////. -->
        <div class='d-flex flex-column justify-content-center'>
            <div class='d-flex flex-row justify-content-center align-items-center' style='margin-top:50px; margin-bottom: 20px;'> 
<?php
if(isset($_FILES['image']['name'])){
    $nbd= sdocPdo();
    $file_name = $_FILES['image']['name'];
    $file_size = $_FILES['image']['size'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_type = $_FILES['image']['type'];
    $file_parts = explode('.', $_FILES['image']['name']);
    $file_ext = strtolower(end($file_parts));
  
    $extensions= array("jpeg","jpg","png");
  
    if(in_array($file_ext,$extensions)=== false){
       echo "Extension non supportée, veuillez choisir un fichier JPEG ou PNG.";
    }
  
    if($file_size > 2097152){
       echo 'La taille du fichier doit être inférieure à 2 Mo';
    }
  
    $new_file_name = time().".".$file_ext;
  
    if(empty($errors)==true){
        ob_start(); 
       move_uploaded_file($file_tmp,"../img/".$new_file_name);
    //    echo "Fichier téléchargé avec succès";
       $sql = "UPDATE utilisateur SET image = '$new_file_name' WHERE id = '$id_profil'";
        $nbd->exec($sql);
        echo "<script>  
        window.location.href = 'profil.php';
      </script>";
    }
}
?> 
                <form method="post"  enctype="multipart/form-data" id="form">
                <div class="upload">
                <img src="../img/<?php echo $bdimg; ?>" alt="Photo de profil" style="width: 200px; height: 200px; border-radius: 20%;">   
                <div class="round">
                <input type="file" name="image" id="image" class="btn btn-primary" value="modifier image">
                <i class = "fa fa-camera" style = "color: #fff;"></i>
                </div>
                </div>
                </form>
                <script type="text/javascript">
                    document.getElementById("image").onchange = function(){
                    document.getElementById("form").submit();
                    };
                </script>
                <ul>
                    <li class='liProfil'><b>Nom :</b><?php echo ucfirst($bdnom) ;?> </li> 
                    <li class='liProfil'><b>Prenom :</b> <?php echo ucfirst($bdprenom) ;?>  </li>
                    <li class='liProfil'><b>Adresse : </b><?php echo $bdadresse ;?></li>
                    <?php if($ctel == 0 && $bdtelephone != ''){?>
                    <li class='liProfil'><b>Téléphone : </b><?php echo $bdtelephone ;?></li>
                    <?php }?>
                    <li class='liProfil'><b>Specialité 1: </b><?php echo $bdspecialite ;?> </li>
                    <?php if($bdspecialite2 != ''){ ?>
                    <li class='liProfil'><b>Specialité 2: </b><?php echo $bdspecialite2 ;?> </li>
                    <?php } ?>
                    <?php if($bdspecialite3 != ''){ ?>
                    <li class='liProfil'><b>Specialité 3: </b><?php echo $bdspecialite3 ;?> </li>
                    <?php } ?>
                    <?php if($cemail==0){?>
                    <li class='liProfil'><b>Email : </b><?php echo $bdemail ;?> </li>
                    <?php }?>
                    <?php if($bdcom != ''){?>
                    <li class='liProfil'><b>Commentaire : </b><?php echo $bdcom ;?> </li>
                    <?php }?>
                    <li class='liProfil'><b>ville : </b><?php echo ucfirst($bdville) ;?> </li>
                    <li class='liProfil'><b>les consultations a domiciles : </b><?php echo $bddom ;?> </li>
                    <a href='javascript:void(0)'  class='btn btn-primary' style='padding: 5px 50px;' onclick='' data-bs-toggle='modal' data-bs-target='#exampleModal'>
                        <i class='fa fa-edit'></i>
                            Modifier Mes Infos
                    </a>
                    <a href='javascript:void(0)'  class='btn btn-primary' style='padding: 5px 50px;' onclick='' data-bs-toggle='modal' data-bs-target='#deleteModal'>
                        <i class='fa fa-trash' id='aa'></i>
                           Supprimer Mon Profil
                    </a>
                </ul>
             </div>

<!-- ///////////////////////////////////////////modal modifier////////////// -->
<style>
    .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
            width: 100%;
        }
</style>
        <div class='modal fade' id='exampleModal' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>
            <div class='modal-dialog'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h5 class='modal-title' id='exampleModalLabel'>Modifier votre profil</h5>
                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                    </div>
                    <div class='modal-body'>
                        <form method='post' action='edit_profil.php'>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label" >Nom: *</label>
                            <input type="text" class="form-control" id="recipient-name" value="<?php echo $bdnom ; ?>" name="nom">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPrenom" class="form-label">Prenom : *</label>
                            <input type="text" class="form-control" id="exampleInputPrenom" name="prenom" value="<?php echo $bdprenom ; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address : *</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" value="<?php echo $bdemail ; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputTelephone" class="form-label">Numero de telephone :</label>
                            <input type="text" class="form-control" id="exampleInputTelephone" name="tel" value="<?php echo $bdtelephone ; ?>">
                        </div>
                        <p>Spécialité : * </p>
                        <div class="mb-3">
                        <select class="form-select" aria-label="Default select example" name="spec" >
                            <option value="" >Spécialité</option>
                            <option value="Générale" <?php if($bdspecialite=='Générale') echo "selected" ; ?>>Générale</option>
                            <option value="Addictologie" <?php if($bdspecialite=='Addictologie') echo "selected" ; ?>>Addictologie</option>
                            <option value="Biologie medicale" <?php if($bdspecialite=='Biologie medicale') echo "selected" ; ?>>Biologie medicale</option>
                            <option value="Cardiologie" <?php if($bdspecialite=='Cardiologie') echo "selected" ; ?>>Cardiologie</option>
                            <option value="Dermatologie" <?php if($bdspecialite=='Dermatologie') echo "selected" ; ?>>Dermatologie</option>
                            <option value="Endocrinologie" <?php if($bdspecialite=='Endocrinologie') echo "selected" ; ?>>Endocrinologie</option>
                            <option value="Génétique" <?php if($bdspecialite=='Génétique') echo "selected" ; ?>>Génétique</option>
                            <option value="Hématologie" <?php if($bdspecialite=='Hématologie') echo "selected" ; ?>>Hématologie</option>
                            <option value="Infectiologie" <?php if($bdspecialite=='Infectiologie') echo "selected" ; ?>>Infectiologie</option>
                            <option value="Médecine interne" <?php if($bdspecialite=='Médecine interne') echo "selected" ; ?>>Médecine interne</option>
                            <option value="Neurologie" <?php if($bdspecialite=='Neurologie') echo "selected" ; ?>>Neurologie</option>
                            <option value="Ongologie" <?php if($bdspecialite=='Ongologie') echo "selected" ; ?>>Ongologie</option>
                            <option value="Psychiatrie" <?php if($bdspecialite=='Psychiatrie') echo "selected" ; ?>>Psychiatrie</option>
                            <option value="Radiologie" <?php if($bdspecialite=='Radiologie') echo "selected" ; ?>>Radiologie</option>
                            <option value="Santé public" <?php if($bdspecialite=='Santé public') echo "selected" ; ?>>Santé public</option>
                            <option value="Urologie" <?php if($bdspecialite=='Urologie') echo "selected" ; ?>>Urologie</option>
                            <option value="Vénérologie" <?php if($bdspecialite=='Vénérologie') echo "selected" ; ?>>Vénérologie</option>
                        </select></div>
                        <p>Spécialité 2: </p>
                        <div class="mb-3">
                        <select class="form-select" aria-label="Default select example" name="spec2" >
                        <option value="" >Spécialité</option>
                            <option value="Générale" <?php if($bdspecialite2=='Générale') echo "selected" ; ?>>Générale</option>
                            <option value="Addictologie" <?php if($bdspecialite2=='Addictologie') echo "selected" ; ?>>Addictologie</option>
                            <option value="Biologie medicale" <?php if($bdspecialite2=='Biologie medicale') echo "selected" ; ?>>Biologie medicale</option>
                            <option value="Cardiologie" <?php if($bdspecialite2=='Cardiologie') echo "selected" ; ?>>Cardiologie</option>
                            <option value="Dermatologie" <?php if($bdspecialite2=='Dermatologie') echo "selected" ; ?>>Dermatologie</option>
                            <option value="Endocrinologie" <?php if($bdspecialite2=='Endocrinologie') echo "selected" ; ?>>Endocrinologie</option>
                            <option value="Génétique" <?php if($bdspecialite2=='Génétique') echo "selected" ; ?>>Génétique</option>
                            <option value="Hématologie" <?php if($bdspecialite2=='Hématologie') echo "selected" ; ?>>Hématologie</option>
                            <option value="Infectiologie" <?php if($bdspecialite2=='Infectiologie') echo "selected" ; ?>>Infectiologie</option>
                            <option value="Médecine interne" <?php if($bdspecialite2=='Médecine interne') echo "selected" ; ?>>Médecine interne</option>
                            <option value="Neurologie" <?php if($bdspecialite2=='Neurologie') echo "selected" ; ?>>Neurologie</option>
                            <option value="Ongologie" <?php if($bdspecialite2=='Ongologie') echo "selected" ; ?>>Ongologie</option>
                            <option value="Psychiatrie" <?php if($bdspecialite2=='Psychiatrie') echo "selected" ; ?>>Psychiatrie</option>
                            <option value="Radiologie" <?php if($bdspecialite2=='Radiologie') echo "selected" ; ?>>Radiologie</option>
                            <option value="Santé public" <?php if($bdspecialite2=='Santé public') echo "selected" ; ?>>Santé public</option>
                            <option value="Urologie" <?php if($bdspecialite2=='Urologie') echo "selected" ; ?>>Urologie</option>
                            <option value="Vénérologie" <?php if($bdspecialite2=='Vénérologie') echo "selected" ; ?>>Vénérologie</option>
                        </select></div>
                        <p>Spécialité 3: </p>
                        <div class="mb-3">
                        <select class="form-select" aria-label="Default select example" name="spec3">
                        <option value="" >Spécialité</option>
                            <option value="Générale" <?php if($bdspecialite3=='Générale') echo "selected" ; ?>>Générale</option>
                            <option value="Addictologie" <?php if($bdspecialite3=='Addictologie') echo "selected" ; ?>>Addictologie</option>
                            <option value="Biologie medicale" <?php if($bdspecialite3=='Biologie medicale') echo "selected" ; ?>>Biologie medicale</option>
                            <option value="Cardiologie" <?php if($bdspecialite3=='Cardiologie') echo "selected" ; ?>>Cardiologie</option>
                            <option value="Dermatologie" <?php if($bdspecialite3=='Dermatologie') echo "selected" ; ?>>Dermatologie</option>
                            <option value="Endocrinologie" <?php if($bdspecialite3=='Endocrinologie') echo "selected" ; ?>>Endocrinologie</option>
                            <option value="Génétique" <?php if($bdspecialite3=='Génétique') echo "selected" ; ?>>Génétique</option>
                            <option value="Hématologie" <?php if($bdspecialite3=='Hématologie') echo "selected" ; ?>>Hématologie</option>
                            <option value="Infectiologie" <?php if($bdspecialite3=='Infectiologie') echo "selected" ; ?>>Infectiologie</option>
                            <option value="Médecine interne" <?php if($bdspecialite3=='Médecine interne') echo "selected" ; ?>>Médecine interne</option>
                            <option value="Neurologie" <?php if($bdspecialite3=='Neurologie') echo "selected" ; ?>>Neurologie</option>
                            <option value="Ongologie" <?php if($bdspecialite3=='Ongologie') echo "selected" ; ?>>Ongologie</option>
                            <option value="Psychiatrie" <?php if($bdspecialite3=='Psychiatrie') echo "selected" ; ?>>Psychiatrie</option>
                            <option value="Radiologie" <?php if($bdspecialite3=='Radiologie') echo "selected" ; ?>>Radiologie</option>
                            <option value="Santé public" <?php if($bdspecialite3=='Santé public') echo "selected" ; ?>>Santé public</option>
                            <option value="Urologie" <?php if($bdspecialite3=='Urologie') echo "selected" ; ?>>Urologie</option>
                            <option value="Vénérologie" <?php if($bdspecialite3=='Vénérologie') echo "selected" ; ?>>Vénérologie</option>
                        </select></div>
                        <div class="mb-3">
                            <label for="exampleInputAdresse" class="form-label">Adresse :</label>
                            <input type="text" class="form-control" id="exampleInputAdresse" name="adresse" value="<?php echo $bdadresse ; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="message-text" class="col-form-label">Commentaire:</label>
                            <input type="text" class="form-control" id="message-text" value="<?php echo $bdcom ; ?>" name="com"></textarea>
                        </div>
                         <p>Ville :</p>
                        <div class="mb-3">
                        <select class="form-select" aria-label="Default select example" name="ville">
                        <option value="agadir" >Agadir</option>
                        <option value="al laioun" >Al laioun</option>
                        <option value="bouarfa" >Bouarfa</option>
                        <option value="casablanca" >Casablanca</option>
                        <option value="dakhla" >Dakhla</option>
                        <option value="el hoceima" >El hoceima</option>
                        <option value="fes" >Fes</option>
                        <option value="figuig" >Figuig</option>
                        <option value="guelmim" >Guelmim</option>
                        <option value="jerada" >Jerada</option>
                        <option value="kenitra" >Kenitra</option>
                        <option value="laioun" >Laioun</option>
                        <option value="marrackech" >Marrackech</option>
                        <option value="nador" >Nador</option>
                        <option value="oujda" selected>Oujda</option>
                        <option value="rabat" >Rabat</option>
                        <option value="safi" >Safi</option>
                        <option value="tanger" >Tanger</option>
                        <option value="youssofiya" >youssofiya</option>
                        <option value="zagoura" >Zagoura</option>
                    </select></div>
                        des consultations a domiciles :
                        <select class="form-select" aria-label="Default select example" name="dom">
                            <option value="Non" <?php if($bddom=='Non') echo "selected" ; ?>>Non</option>
                            <option value="Oui" <?php if($bddom=='Oui') echo "selected" ; ?>>Oui</option>
                        </select><br>
 <!--non afficher -->   <input type='hidden' name='id' value="<?php echo $id_profil ; ?>">
                        <div class='modal-footer'>
                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Fermer</button>
                            <input type='submit' name='sub' value='Modifier' class='btn btn-primary' >
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- ////////////////////////////////modals supprimer///////////////////////// -->
        <style>
            div .fa-exclamation-triangle{
                color:yellow;
            }
        </style>
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">supprimer le profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                <div> Êtes-vous sûr de vouloir supprimer définitivement votre profil ?</div>
            </div>
            <div class="modal-footer">
                <form method="post" action='<?php echo"delete.php?id=$id_profil"; ?>'>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" name="supp" value="supprimer" class="btn btn-primary">
                </form>
            </div>
            </div>
        </div>
        </div>
     </body>
     </html>


        
