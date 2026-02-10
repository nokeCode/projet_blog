
<?php 
require '../backend/connexionBD.php';

// Vérifier si les données ont été soumises
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_FILES['images'])) {
    echo 'image est la ';
    $uploadDir = '../uploads/';
    $titre = $_POST['title'] ?? '';
    $descrip = $_POST['content'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    session_start();
    $utilisateur = $_SESSION['id_user'] ?? ''; // Récupérer l'ID de l'utilisateur connecté

    // Vérification si l'utilisateur est bien connecté
    if (empty($utilisateur)) {
        echo "<h1 style='color:red;'> Erreur : Vous devez être connecté pour ajouter une recette.</h1>";
        echo "<a href='../views/login.php'><button>Connectez vous !</button></a>";
        exit();
    }

    // Vérification si au moins une image est sélectionnée
    if (empty($_FILES['images']['name'][0])) {
        echo "<h1 style='color:red;'> Aucune image sélectionnée.</h1>";
        exit();
    }

    // Stocker les images dans un tableau
    $imagePaths = [];

    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $fileName = basename($_FILES['images']['name'][$key]);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($tmpName, $uploadFile)) {
            $imagePaths[] = $uploadFile; // Stocker le chemin dans le tableau
        } else {
            echo "<h1 style='color:red;'> Échec du téléchargement du fichier : " . $fileName . "</h1>";
            exit();
        }
    }

    // Transformer le tableau d'images en une chaîne (ex: "image1.jpg,image2.jpg")
    $images = implode(",", $imagePaths);

    // Insertion en base de données
    $sql = "INSERT INTO recettes (title, content, images, id_categ, id_user) 
            VALUES (:titre, :descrip, :images, :categorie, :utilisateur)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':titre' => $titre,
            ':descrip' => $descrip,
            ':images' => $images,
            ':categorie' => $categorie,
            ':utilisateur' => $utilisateur
        ]);

        session_start();
        $_SESSION['ajout_message'] = "Recette ajouter avec succes !";
        header("Location: ../views/profile.php");
        exit();

    } catch (PDOException $e) {
        echo "<h1 style='color:red;'> Erreur : " . $e->getMessage() . "</h1>";
    }
} else {
    echo "<h1 style='color:red;'> Erreur : Requête invalide.</h1>";
}
?>
