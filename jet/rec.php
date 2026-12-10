<?php
require_once __DIR__ . '/../database.php';
$nbd= sdocPdo();
// Récupération de l'ID de l'utilisateur à partir du paramètre GET
if (isset($_GET['id'])) {
    $id_profil = $_GET['id'];
} else {
    // Redirection si l'ID n'est pas spécifié
    header('Location: index.php');
    exit();
}

// Récupération des informations de l'utilisateur à partir de la base de données
$req = $nbd->prepare('SELECT nom, prenom FROM utilisateur WHERE id = ?');
$req->execute(array($id_profil));
$donnees = $req->fetch();

// Affichage des informations de l'utilisateur
echo "<script>alert('Mise à jour effectuée avec succès.')</script>";
echo 'Nom : ' . $donnees['nom'] . '<br>';
echo 'Prénom : ' . $donnees['prenom'] . '<br>';
?>
