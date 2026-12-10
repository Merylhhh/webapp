<?php
require_once __DIR__ . '/../database.php';
$nbd = sdocPdo();
$bdimg = '';
session_start();
    $passwd = $_SESSION['passwd'];
    $email = $_SESSION['email'];
$req = $nbd->prepare('SELECT image FROM utilisateur WHERE email = ? AND passwd = ?');
    $req->execute(array($email, $passwd));
    $ligne = $req->fetch();
    $bdimg = $ligne['image'];
if (isset($_FILES['image']['name'])) {
    $file_name = $_FILES['image']['name'];
    $file_size = $_FILES['image']['size'];
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_type = $_FILES['image']['type'];
    $file_parts = explode('.', $_FILES['image']['name']);
    $file_ext = strtolower(end($file_parts));
    $extensions = array("jpeg", "jpg", "png");

    if (!in_array($file_ext, $extensions)) {
        echo "Extension non supportée, veuillez choisir un fichier JPEG ou PNG.";
    }

    if ($file_size > 2097152) {
        echo 'La taille du fichier doit être inférieure à 2 Mo.';
    }

    $new_file_name = time() . "." . $file_ext;

    if (empty($errors)) {
        move_uploaded_file($file_tmp, "../img/" . $new_file_name);
        $sql = "UPDATE utilisateur SET image = '$new_file_name' WHERE email = '$email' AND passwd = '$passwd'";
        $nbd->exec($sql);
        header('Location: profil.php');
        exit(1);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo de profil</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
</head>

<style>
    .upload{
        width: 225px;
        position: relative;
        margin: auto;
        margin-top: 8%;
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
        border-radius: 25%;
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
    a{
        margin-left: 46%;
        margin-top: 7%;
    }
            
</style>

<body>
    <form method="post" enctype="multipart/form-data" id="form">
        <div class="upload">
            <img src="../img/<?php echo $bdimg; ?>" alt="Photo de profil" style="width: 200px; height: 200px; border-radius: 20%;">
            <div class="round">
                <input type="file" name="image" id="image" class="custom-file-input" value="modifier image">
                <i class="fa fa-picture-o" style="color: white;"></i>
            </div>
        </div>
    </form>
    <script type="text/javascript">
        document.getElementById("image").onchange = function() {
            document.getElementById("form").submit();
        };
    </script>
    <a href="profil.php" class="btn btn-primary">ignorer</a>
</body>

</html>
