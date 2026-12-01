<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$login = trim($_POST["login"] ?? '');
$mdp = $_POST["mdp"] ?? '';

require_once "./info_bdd.php";
require_once "./gestion_secret.php";

try {
    $statement = $pdo->prepare("SELECT login, mdp, sel, nom, prenom, role FROM utilisateur WHERE login = :login");
    $statement->execute([
        'login' => $login
    ]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (
        $user
        && !empty($user['sel'])
        && verifier_mdp($mdp, (string) $user['sel'], (string) $user['mdp'], recuperer_poivre())
    ) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        $_SESSION['roleUser'] = $user['role'];

        header('Location: index.php?page=admin');
        exit();
    }

    header("Location: index.php?page=connexion&erreur=" . urlencode("Problème de connexion (identifiant ou mot de passe incorrect)"));
    exit();
} catch (PDOException $monException) {
    error_log("Erreur SQL connexion_exe.php : " . $monException->getMessage());
    header("Location: index.php?page=connexion&erreur=" . urlencode("Erreur technique lors de la connexion"));
    exit();
}