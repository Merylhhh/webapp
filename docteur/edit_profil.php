<?php
require_once __DIR__ . '/../database.php';

function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
if(isset($_POST['sub'])){
    $nbd= sdocPdo();
    //echo "salut";
     if(!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['spec'])){
        $nom=test_input($_POST['nom']);
        $prenom=test_input($_POST['prenom']);
        $email=test_input($_POST['email']);
        $adresse=test_input($_POST['adresse']);
        $tel=test_input($_POST['tel']);
        $spec=$_POST['spec'];
        $spec2=$_POST['spec2'];
        $spec3=$_POST['spec3'];
        $com=test_input($_POST['com']);
        $ville=test_input($_POST['ville']);
        $dom=test_input($_POST['dom']);
        $id_profil = test_input($_POST['id']);
        if(($req = $nbd->prepare('UPDATE utilisateur SET nom=?, prenom=?, email=?, adresse=?, telephone=?,commentaire=?,ville=?,dom=?,specialite=?,specialite2=?,specialite3=? WHERE id=?'))){
            $req->execute(array($nom, $prenom,$email,$adresse,$tel,$com,$ville,$dom,$spec,$spec2,$spec3 ,$id_profil));
            header("Location: profil.php?id=$id_profil");
            exit(1);
        } else {
            echo "<script>alert('Échec de la mise à jour.')</script>";
        }
        
    
    }else echo "<script> alert('attention, les champs \'nom, prenom,spécialité et email\' sont obligatoires'); </script>";
    
}
    ?>