
<?php


?>


<!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta http-equiv='X-UA-Compatible' content='IE=edge'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Profil</title>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
                <link rel ='stylesheet'href='bootstrap/css/bootstrap.css'>
                <script src='bootstrap/js/bootstrap.js'></script>
                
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
                            display:flex;
                            align-items: center;
                        }
                        nav div{
                            background-color: gray;
                        }
                        .fa-edit{
                            color:black;
                        }
                        .fa-trash{
                            color:red;
                        }
                        footer{
                            background-color: gray;
                            display:flex;
                            flex-direction: column;
                            align-items: center;
                            margin-bottom:1%;
                        }
                        
                </style>
            </head>
            <body>
                <nav class='navbar navbar-expand-lg bg-light'>
                    <div class='container-fluid'>
                        <div class='logo'>
                            <img src='images/logo-no-background.png' alt='sdoc' width='40' height='24'>
                            <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
                        </div>
                        <button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#navbarSupportedContent' aria-controls='navbarSupportedContent' aria-expanded='false' aria-label='Toggle navigation'>
                            <span class='navbar-toggler-icon'></span>
                        </button>
                        <div>
                        <a class='btn btn-primary' href='authentification.php'><i class='fa fa-sign-out' aria-hidden='true'></i>Deconnexion</a>
                        <a class='btn btn-primary' href='sdoc.php'><i class='fa fa-home'></i>Home</a>
                        </div>
                    </div>
                </nav>
            
                <div class='d-flex flex-column justify-content-center'>
                <div class='d-flex flex-row justify-content-center align-items-center' style='margin-top:50px; margin-bottom: 20px;'>
                    
                    <ul>
                        <li class='liProfil'><b>Nom : $bdnom </b></li> 
                        <li class='liProfil'><b>Prenom : $bdprenom </b> </li>
                        <li class='liProfil'><b>Localisation : $bdadresse</b></li>
                        <li class='liProfil'><b>Téléphone : $bdtelephone</b></li>
                        <li class='liProfil'><b>Specialité : $bdspecialite</b> </li>
                        <li class='liProfil'><b>Email : $bdemail</b> </li>
                        <li class='liProfil'><b>Commentaire : $bdcom</b> </li>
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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ='stylesheet'href='bootstrap/css/bootstrap.css'>
</head>
<body>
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
                        <label for="recipient-name" class="col-form-label" >Nom:</label>
                        <input type="text" class="form-control" id="recipient-name" value="<?php echo $bdnom ; ?>" name="nom">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPrenom" class="form-label">Prenom</label>
                        <input type="text" class="form-control" id="exampleInputPrenom" name="prenom" value="<?php echo $bdprenom ; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" value="<?php echo $bdemail ; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputTelephone" class="form-label">Numero de telephone</label>
                        <input type="text" class="form-control" id="exampleInputTelephone" name="tel" value="<?php echo $bdtelephone ; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputSpec" class="form-label">Specialite</label>
                        <input type="text" class="form-control" id="exampleInpuSpec" name="spec" value="<?php echo $bdspecialite ; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputAdresse" class="form-label">Adresse</label>
                        <input type="text" class="form-control" id="exampleInputAdresse" name="adresse" value="<?php echo $bdadresse ; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="message-text" class="col-form-label">Commentaire:</label>
                        <input type="text" class="form-control" id="message-text" value="<?php echo $bdcom ; ?>" name="com"></textarea>
                    </div>
                    <input type='hidden' name='id' value="<?php echo $id_profil ; ?>">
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
                color:red;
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
                <div> etes vous sur de supprimer votre profil definitivement ?</div>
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