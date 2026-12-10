<?php
    if(isset($_POST['subm'])){
        $dir="../localisation";
        $image=$_FILES['img']['name'];
        $image_tmp=$_FILES['img']['tmp_name'];
        move_uploaded_file($image_tmp,$dir . $image);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Localisation</title>
    <link rel ='stylesheet'href='../bootstrap/css/bootstrap.css'>
</head>
<body>
    <form action="">
        <img src="../localisation/<?php echo $image ;?>" alt="image de localisation">
        <input type="file" enctype="multipart/form-data" name="img">
        <input type="submit" value="envoyer" name="subm">
    </form>
</body>
</html>