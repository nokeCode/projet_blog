<?php
require_once '../backend/connexionBD.php';
session_start();
$id_recette = $_SESSION['id_user'] ?? '';

// Vérifier si les données du formulaire sont présentes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //$id_recette = $_POST['id_recette'];
    $title_recette = $_POST['title_recette'];
    $contenu_recette = $_POST['contenu'];

    // Vérifier si une nouvelle image est envoyée
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        // Vérification du type de fichier (image)
        $image_tmp_name = $_FILES['new_image']['tmp_name']; //Récupération du dossier temporaire où l'image est stockéé sur le serveur 
        $image_name = basename($_FILES['new_image']['name']); // Récupération du nom de l'image
        //$fileName = basename($_FILES['images']['name'][$key]);
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION); //Récupération de l'extension du fichier
        // La fonction pathinfo retourne des informations sur le chemin d'un fichier.

        // Autoriser uniquement certains types de fichiers
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        //Vérification avec les extensions du tableau 
        if (in_array(strtolower($image_ext), $allowed_extensions)) {
            // Créer un nom unique pour l'image
            $new_image_name = uniqid() . '.' . $image_ext; //Pour éviter les conflits de noms de fichiers, j'utilise uniqid() pour générer un nom unique basé sur un horodatage.
            $upload_dir = '../uploads/';

            // Déplacer l'image du dossier temporaire vers le dossier "uploads"
            if (move_uploaded_file($image_tmp_name, $upload_dir . $new_image_name)) {
                // L'image a été téléchargée avec succès, on met à jour le nom dans la base de données
                $sql = "UPDATE recettes SET title = ?, images = ?, content = ? WHERE id_re = ?";
                $stmt = $pdo->prepare($sql);
                $new_image_name_bd = $upload_dir.$new_image_name;
                try {
                    $stmt->execute([$title_recette, $new_image_name_bd, $contenu_recette, $id_recette]);
                    echo "<h1 style='text-align:center; color:green;'> Recette Modifiée avec succès.</h1>";
                    header("Location: ../views/profile.php");
                    exit();
                } catch (PDOException $e) {
                    echo "<h1 style='color:red;'> Erreur : " . $e->getMessage() . "</h1>";
                }
            } else {
                echo "Erreur lors de l'upload de l'image.";
            }
        } else {
            echo "Seuls les fichiers image sont autorisés.";
        }
    } else {
        // Si aucune nouvelle image n'est sélectionnée, on garde l'image actuelle
        $sql = "UPDATE recettes SET title_recette = ?, contenu_recette = ? WHERE id_recette = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title_recette, $contenu_recette, $id_recette]);

        // Rediriger vers la page article.php avec la recette mise à jour
        header("Location: article.php?id=" . $id_recette);
        exit();
    }
}
