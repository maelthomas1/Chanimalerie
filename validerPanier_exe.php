<?php
session_start();
require "./info_bdd.php";

// Vérification de la connexion
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=connexionClient&erreur=Veuillez vous connecter");
    exit();
}

$idClient = $_SESSION['user']['idClient'];

try {
    // On cherche le panier en cours ('PAN') pour ce client
    $sqlSearch = "SELECT idCommande FROM commande WHERE idClient = :idC AND idStatut = 'PAN'";
    $stmt = $pdo->prepare($sqlSearch);
    $stmt->execute(['idC' => $idClient]);
    $panier = $stmt->fetch();

    if ($panier) {
        // Mise à jour du statut de 'PAN' vers 'VAL' (Validée)
        $sqlUpdate = "UPDATE commande SET idStatut = 'VAL', dateCommande = CURDATE() 
                      WHERE idCommande = :idC";
        $pdo->prepare($sqlUpdate)->execute(['idC' => $panier['idCommande']]);

        // Redirection avec message de succès vers l'accueil ou les produits
        header("Location: index.php?page=produits&info=Félicitations ! Votre commande est validée.");
        exit();
    } else {
        header("Location: index.php?page=panier&erreur=Votre panier est vide.");
        exit();
    }
} catch (Exception $e) {
    header("Location: index.php?page=panier&erreur=Erreur lors de la validation.");
    exit();
}
?>