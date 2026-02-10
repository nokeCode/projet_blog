<?php
// db.php - Paramètres de connexion à la base de données
$host = 'YOUR_HOST';
$dbname = 'YOUR_DB_NAME';
$username = 'YOUR_USERNAME';
$password = 'YOUR_PASSWORD';

try {
    // essaie en classe avec un pdo explication
    //$connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, );
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8;port=3306", $username, $password, ) ;
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION) ;
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>