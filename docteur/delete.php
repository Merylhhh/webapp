<?php
require_once __DIR__ . '/../database.php';
function test_input($data) {
    $data = trim($data); //Supprimer les caractères inutiles
    $data = stripslashes($data); // Supprimez les barres obliques inverses (\) des données d'entrée de l'utilisateur
    $data = htmlspecialchars($data);// convertit les caractères spéciaux en entités HTML
    return $data;
}
if (isset($_GET['id'])) {
    $id_profil=test_input($_GET['id']);
    $nbd= sdocPdo();
    if(($req = $nbd->prepare('DELETE FROM utilisateur  WHERE id=?'))){
        $req->execute(array( $id_profil));
        header("Location: authentification.php");
        exit(1);
    } else {
        echo "<script>alert('Échec de la suppression.')</script>";
    }
    $nbd=NULL;
}


?>