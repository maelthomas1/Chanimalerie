<?php
session_start();

require_once __DIR__ . '/info_bdd.php';
require_once __DIR__ . '/gestion_secret.php';

$ipClient = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$login = trim($_POST['login'] ?? '');
$mdp = $_POST['mdp'] ?? '';

// Fonction locale d'écriture normalisée dans les logs
$logAuth = function (string $statut, string $detail, string $pseudo = '') use ($ipClient): void {
    $date = date('Y-m-d H:i:s');
    $pseudoLog = $pseudo !== '' ? preg_replace('/[^a-zA-Z0-9_.-]/', '_', $pseudo) : 'vide';
    $ligne = sprintf('[%s] [%s] [connexionClient_exe.php] %s | pseudo=%s | ip=%s', $date, $statut, $detail, $pseudoLog, $ipClient);
    error_log($ligne);
};

// Vérification des champs avant requête BDD
if ($login === '' || $mdp === '') {
    $logAuth('AUTH_FAIL', 'Tentative avec identifiant ou mot de passe manquant', $login);
    header('Location: index.php?page=connexionClient&erreur=' . urlencode('Veuillez renseigner votre identifiant et votre mot de passe.'));
    exit();
}

if (mb_strlen($login) > 64 || mb_strlen($mdp) > 255) {
    $logAuth('AUTH_FAIL', 'Longueur de saisie hors limites', $login);
    header('Location: index.php?page=connexionClient&erreur=' . urlencode('Identifiant ou mot de passe invalide.'));
    exit();
}

try {
    // On récupère le client et son mot de passe haché grâce à son pseudo
    $statement = $pdo->prepare('SELECT idClient, nom, prenom, sel, pseudo, mdp FROM client WHERE pseudo = :loginRequete');
    $statement->execute(['loginRequete' => $login]);
    $client = $statement->fetch(PDO::FETCH_ASSOC);

    // Vérification si le client existe ET si le mot de passe correspond au hash
    if ($client && isset($client['mdp']) && verifier_mdp($mdp, $client['sel'], $client['mdp'])) {
        // Connexion OK
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'idClient' => $client['idClient'],
            'nom'      => $client['nom'],
            'prenom'   => $client['prenom'],
            'pseudo'   => $client['pseudo'],
        ];
        $_SESSION['prenom'] = $client['prenom'];

        // $logAuth('AUTH_SUCCESS', 'Connexion client réussie (id=' . $client['idClient'] . ')', $client['pseudo']);
        error_log("Connexion réussie pour le pseudo : {$client['pseudo']} depuis l'IP : $ipClient");
        header('Location: index.php?page=produits');
        exit();
    } else {
        // Connexion KO
        // $logAuth('AUTH_FAIL', 'Identifiant inexistant ou mot de passe invalide', $login);
        error_log("Tentative de connexion échouée pour le pseudo : $login depuis l'IP : $ipClient");
        header('Location: index.php?page=connexionClient&erreur=' . urlencode('Identifiant ou mot de passe incorrect.'));
        exit();
    }
} catch (PDOException $e) {
    $logAuth('DB_ERROR', 'Erreur PDO lors de la connexion : ' . $e->getMessage(), $login);
    header('Location: index.php?page=connexionClient&erreur=' . urlencode('Une erreur technique est survenue lors de la connexion.'));
    exit();
}
?>