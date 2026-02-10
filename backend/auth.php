<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Démarrer la session si aucune session active
}
require_once '../backend/connexionBD.php'; // Connexion à la base de données


// Fonction pour exiger une authentification avant d'accéder à une page protégée
function require_auth() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: ../views/login.php");
        exit();
    }
}

//  Gestion de la connexion utilisateur
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['logemail']);
    $password = trim($_POST['logpassword']);

    //  Vérification des champs vides
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Veuillez remplir tous les champs.";
        header("Location: ../views/login.php");
        exit();
    }

    try {
        // Vérifier si l'utilisateur existe dans la base
        $sql = "SELECT id_user, nom_user, email, password_u FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        //  Vérification du mot de passe
        if ($user && password_verify($password, $user['password_u'])) {
            //  Connexion réussie -> Stocker les infos utilisateur dans la session
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nom_user'] = $user['nom_user'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../views/profile.php"); //  Redirection vers la page profil
            exit();
        } else {
            $_SESSION['error_message'] = "E-mail ou mot de passe incorrect.";
            header("Location: ../views/login.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Erreur de connexion : " . $e->getMessage();
        header("Location: ../views/login.php");
        exit();
    }
}

?>