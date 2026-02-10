<?php 

include 'connexionBD.php';

// Récupérer l'ID de la recette
$id_recette = isset($_GET['id']) ? $_GET['id'] : null;

// Récupérer l'image de la recette avant suppression
$sql_select = $pdo->prepare("SELECT images FROM recettes WHERE id_re = :id_recette");
$sql_select->execute(array('id_recette' => $id_recette));
$image_path = $sql_select->fetchColumn();

// Préparer la requête DELETE
$sql = $pdo->prepare("DELETE FROM recettes WHERE id_re = :id_recette");

try {
    // Exécuter la requête
    $sql->execute(array('id_recette' => $id_recette));

    // Supprimer l'image du dossier
    if (file_exists($image_path)) {
        unlink($image_path);
    }

    // Stocker un message de succès dans la session et rediriger
    session_start();
    $_SESSION['success_message'] = "Recette supprimée avec succès.";
    header('location: ../views/profile.php');
    exit();
} catch (Exception $e) {
    //echo "Erreur lors de la suppression: " . $e->getMessage();
    $_SESSION['faild_message'] = "Erreur de suppression !";
    header('location: ../views/profile.php' );
}
