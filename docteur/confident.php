<?php
require_once __DIR__ . '/../database.php';
$nbd= sdocPdo();
$bdemail=$bdnom=$bdprenom=$bdpasswd=$newpasswd='';
session_start();

// Accéder aux informations stockées dans la variable de session
$passwd = $_SESSION['passwd'];
$email = $_SESSION['email'];
        
        
$requet=$nbd->prepare('SELECT * FROM utilisateur WHERE (email= ? AND passwd= ? ) ');
$requet->execute(array($email,$passwd));
while($ligne=$requet->fetch()){
    //$id_profil=$ligne['id'];
    $bdemail =$ligne['email'];
    $bdtelephone=$ligne['telephone'];
    $bdctel= $ligne['checktel'];
    $bdcemail=$ligne['checkemail'];
 }
 $ctel=$cemail='';
 if(isset($_POST['subm'])){
    $ctel = isset($_POST['checktel']) ? 1 : 0;
    $cemail = isset($_POST['checkemail']) ? 1 : 0;
    $sql="UPDATE utilisateur SET checktel=?,checkemail=? where email=? AND passwd=?";
    $res=$nbd->prepare($sql);
    $res->execute(array($ctel,$cemail,$email,$passwd));
    header('Location: profil.php');
 }

 $nbd=NULL;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
    <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
    <title>Parametre</title>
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
        .logo{
            margin:2px 100px;
            display:flex;
            align-items: center;
        }
        nav div{
            background-color: white;
        }
        ul li{
            list-style:none;
            color: white;
        }
        .container {
            text-align:center;
            margin-top: 10%;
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
    <div class="container">
    <form action="" method="post">
    <ul>
        <li class='liProfil'><b>Téléphone : </b><?php echo $bdtelephone ;?></li>
        <li class='liProfil'><input type="checkbox"  name="checktel" <?php if($bdctel==1) echo "checked"; ?>> Cacher l'information</li>
        <li class='liProfil'><b>Email : </b><?php echo $bdemail ;?> </li>
        <li class='liProfil'><input type="checkbox"  name="checkemail" <?php if($bdcemail==1) echo "checked"; ?>> Cacher l'information</li>
        <li class='liProfil'><input type="submit" value="Modifier" class="btn btn-primary" name="subm"></li>
    </ul>
    </form>
    </div>
</body>
</html>