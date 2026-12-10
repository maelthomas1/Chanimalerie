<?php
session_start();

$nomSaisi       = trim($_POST['nom'] ?? '');
$prenomSaisi    = trim($_POST['prenom'] ?? '');
$mailSaisi      = trim($_POST['mail'] ?? '');
$telephoneSaisi = trim($_POST['telephone'] ?? '');
$sujetSaisi     = trim($_POST['sujet'] ?? '');
$messageSaisi   = trim($_POST['message'] ?? '');

$_SESSION['saisie'] = [
    'nom'       => $nomSaisi,
    'prenom'    => $prenomSaisi,
    'mail'      => $mailSaisi,
    'telephone' => $telephoneSaisi,
    'sujet'     => $sujetSaisi,
    'message'   => $messageSaisi,
];

if (
    strlen($nomSaisi) < 1 ||
    strlen($prenomSaisi) < 1 ||
    strlen($sujetSaisi) < 1 ||
    strlen($messageSaisi) < 1
) {
    header("location:index.php?page=contact&erreur=Veuillez renseigner tous les champs obligatoires");
    exit;
}

if (!filter_var($mailSaisi, FILTER_VALIDATE_EMAIL)) {
    header("location:index.php?page=contact&erreur=L'adresse email est invalide");
    exit;
}

if (!empty($telephoneSaisi) && !preg_match('/^(?:0|\+33[\s.-]?)[1-9](?:[\s.-]?\d{2}){4}$/', $telephoneSaisi)) {
    header("location:index.php?page=contact&erreur=Le numéro de téléphone doit être au format français (ex: 06 12 34 56 78)");
    exit;
}

require "./info_bdd.php";
require_once "./gestion_secret.php";

$cleChiffrement = getenv('cle_chiffrement');
$nomChiffre     = chiffrer_donnee($nomSaisi, $cleChiffrement);
$prenomChiffre  = chiffrer_donnee($prenomSaisi, $cleChiffrement);
$mailChiffre    = chiffrer_donnee($mailSaisi, $cleChiffrement);
$telChiffre     = !empty($telephoneSaisi) ? chiffrer_donnee($telephoneSaisi, $cleChiffrement) : null;

$resultat = false;
try {
    $requeteInsertion = "INSERT INTO contact (nom, prenom, mail, telephone, sujet, message, dateEnvoi)
                         VALUES (:nom, :prenom, :mail, :telephone, :sujet, :message, NOW())";
    $statement = $pdo->prepare($requeteInsertion);
    $resultat = $statement->execute([
        ':nom'       => $nomChiffre,
        ':prenom'    => $prenomChiffre,
        ':mail'      => $mailChiffre,
        ':telephone' => $telChiffre,
        ':sujet'     => $sujetSaisi,
        ':message'   => $messageSaisi,
    ]);
} catch (PDOException $monException) {
    echo "Erreur SQL : " . $monException->getMessage();
    exit;
}

if ($resultat) {
    unset($_SESSION['saisie']);
    header("location:index.php?page=contact&info=Votre message a bien été envoyé à La Chanimalerie");
    exit;
} else {
    header("location:index.php?page=contact&erreur=Un problème est survenu lors de l'envoi du message");
    exit;
}