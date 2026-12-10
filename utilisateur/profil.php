<?php
require_once __DIR__ . '/../database.php';

$bdadresse=$bdcom=$bddom=$bdimg=$bdnom=$bdprenom=$bdspecialite=$bdspecialite2=$bdspecialite3=$bdville=$cemail=$ctel=$bdtelephone='';
if(isset($_POST['subm'])){
    $id=$_POST['id']; 
    $bdemail=$bdnom=$bdprenom=$bdpasswd=$newpasswd='';
    if(isset($id)){
        $nbd= sdocPdo();
        $req = $nbd->prepare('SELECT * from utilisateur WHERE id=?');
        $req->execute(array($id));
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
        $bdimg=$ligne['image'];
        $ctel=$ligne['checktel'];    
        $cemail=$ligne['checkemail'];
    }
    $add=str_replace(' ','+',$bdadresse);
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <style>
        nav {
                margin-top: 1.5%;
                /* margin-bottom: 3%; */
        }
        body{
            /* background: linear-gradient(to right, black, orange); */
            min-height: 96vh;
            /* background-image: url('../images/aa.jpg'); */
            background-size:cover;
            background-color: white;
        }
        .container{
            display:flex;
            flex-direction:column;
            /* align-items: center;  */
            font-family: Verdana, Arial, Helvetica, sans-serif;
            color:black;
            
        }
        .logo{
            display: flex;
            align-items: center;
        }
        ul li{
                list-style:none;
                color: white;
                background-color: red;
            }
         footer{
            background-color: weight;
            display:flex;
            flex-direction: column;
            align-items: center;
            color:black;
        }
        .stl{
            color:blue;
            font-size:23px;
            /* font-weight: bold; */
        }
        .infos{
            font-size:23px;
        }
        .container-fluid {
            margin:1px 80px;
        }
        .img{
            margin-top: 2%;
            text-align:center;
        }
        
    </style>
    <title>Profil</title>
</head>
<body>
    <nav class='navbar navbar-expand-lg bg-secondary'>
        <div class='container-fluid'>
            <div class='logo'>
                <img src='../images/logo-no-background.png' alt='sdoc' width='40' height='24'>
                <a class='navbar-brand' href='#'><span class='sp'>S</span>Doc</a>
            </div>
            <a class='btn btn-primary' href='../sdoc.php'><i class='fa fa-home'></i>Home</a>   
        </div>
    </nav>
    <?php if($bdimg != 'no-image.jpg'){ ?>
    <div class="img">
    <img src="../img/<?php echo $bdimg ?>" alt="Photo de profil" style="width: 200px; height: 200px; border-radius: 50%;">   
    </div>
    <?php }?>
    <div class='d-flex flex-column justify-content-center'>
    <div class='d-flex flex-row justify-content-center align-items-center' style='margin-top:50px; margin-bottom: 20px;'>             
    <div class="card" style="border-radius: 15px; background-color: opacity;">
    
          <div class="card-body p-4 text-black">
                <ul><table>
                    <tr><li class='liProfil'><b><td><span class="stl">Nom :</span></td><td class="infos"> <?php echo ucfirst($bdnom) ;?> </td></b></li> </tr>
                    <tr><li class='liProfil'><b><td><span class="stl">Prenom :</span></td><td class="infos"><?php echo ucfirst($bdprenom) ;?> </td></b> </li></tr>
                    <tr><li class='liProfil'><b><td><span class="stl">Adresse :</span></td><td class="infos"><?php echo $bdadresse ;?></td></b></li></tr>
                    <?php if($ctel == 0 && $bdtelephone != ''){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Téléphone :</span></td><td class="infos"><?php echo $bdtelephone ;?></td></b></li></tr>
                    <?php }?>
                    <tr><li class='liProfil'><b><td><span class="stl">Specialié :</span></td><td class="infos"><?php echo $bdspecialite ;?></b> </td></li></tr>
                    <?php if($bdspecialite2 != ''){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Specialié 2:</span></td><td class="infos"><?php echo $bdspecialite2 ;?></b> </td></li></tr>
                    <?php }?>
                    <?php if($bdspecialite3 != ''){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Specialié 3:</span></td><td class="infos"><?php echo $bdspecialite3 ;?></b> </td></li></tr>
                    <?php }?>
                    <?php if($cemail==0){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Email :</span></td><td class="infos"><?php echo $bdemail ;?></td></b> </li></tr>
                    <?php }?>
                    <?php if($bdcom != ''){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Commentaire :</span> </td><td class="infos"><?php echo $bdcom ;?></td></b> </li></tr>
                    <?php }?>
                    <?php if($bdville != ''){?>
                    <tr><li class='liProfil'><b><td><span class="stl">Ville :</span></td><td class="infos"><?php echo ucfirst($bdville) ;?></td></b> </li></tr>
                    <?php }?>
                    <tr><li class='liProfil'><b><td><span class="stl">Les consultations à domicile :</span></td><td class="infos"> <?php echo $bddom ;?></td></b> </li></tr>
                    
                 </table></ul>
    </div></div>
     </div>
    </div>
    <div class="frame">
    <iframe src="https://maps.google.com/maps?&q=<?php echo $add ;?>&output=embed" width="1262" height="450" ></iframe>
    </div>
    <footer >
        <div>
        <a href='#' class='fa fa-facebook'></a>
        <a href='#' class='fa fa-instagram'></a>
        <a href='#' class='fa fa-twitter'></a><br>
        </div>
        <small style="font-weight: normal;">
            <span >Copyright &copy; <script>document.write(new Date().getFullYear());</script> :</span> 
                        Search Doctor
        </small>
    </footer>
</body>
</html>