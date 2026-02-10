<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// connexion a la base de donné 
require_once '../backend/connexionBD.php';
session_start();

// Vérifier si c'est bien le formulaire d'inscription qui a été soumis (champs 'txtemail')
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['txtemail'])) {
    $nom = trim($_POST['txtnom'] ?? '');
    $email = trim($_POST['txtemail'] ?? '');
    $mot_de_passe = $_POST['txtpassword'] ?? '';

    if (empty($nom) || empty($email) || empty($mot_de_passe)) {
        $_SESSION['register_error'] = "Veuillez remplir tous les champs d'inscription.";
        header('Location: register.php');
        exit();
    }

    // Vérifier si l'email existe déjà
    $checkSql = "SELECT COUNT(*) FROM users WHERE email = :email";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':email' => $email]);
    $count = (int)$checkStmt->fetchColumn();
    if ($count > 0) {
        $_SESSION['register_error'] = "Cet e-mail est déjà utilisé.";
        header('Location: register.php');
        exit();
    }

    // Hashage du mot de passe pour la sécurité
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // on fait l'insertion 
    $sql = "INSERT INTO users (nom_user, email, password_u) VALUES (:nom, :email, :mot_de_passe)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => $mot_de_passe_hash
        ]);

        $_SESSION['register_success'] = "Donnée enregistrée avec succès. Vous pouvez maintenant vous connecter.";
        header('Location: login.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['register_error'] = "Erreur SQL : " . $e->getMessage();
        header('Location: register.php');
        exit();
    }
}
//recuperation des donnée 
require '../backend/auth.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email_log = trim($_POST['logemail']);
    $password = trim($_POST['logpassword']);

    if (empty($email_log) || empty($password)) {
        $_SESSION['error_message'] = "Veuillez remplir tous les champs.";
        header("Location: login.php");
        exit();
    }

    try {
        // Vérifier si l'utilisateur existe
        $sql = "SELECT id_user, nom_user, email, password_u FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email_log]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_u'])) {
            // Connexion réussie
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nom_user'] = $user['nom_user'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php"); // Rediriger vers le tableau de bord
            exit();
        } else {
            $_SESSION['error_message'] = "E-mail ou mot de passe incorrect.";
            header("Location: login.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Erreur de connexion : " . $e->getMessage();
        header("Location: login.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reccetes</title>
    <link href="../css/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <header>
        <?php include '../views/header.php'; ?>
    </header>
    <div class="site-inner" id="main-content">
        <div class="content-area">
            <main class="site-main" role="main">
                <article class="type-page">
                    <?php include '../backend/affiche_image.php';
                        //include '../backend/tes.php';
                    ?>
                </article>
            </main>
        </div>
    </div>
    <footer><?php include 'footer.php'; ?></footer>
</body>
</html>