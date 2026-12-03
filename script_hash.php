<?php
require_once __DIR__ . '/info_bdd.php';
require_once __DIR__ . '/gestion_secret.php';

$stmt = $pdo->query("SELECT idClient, mdp FROM client");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

$update = $pdo->prepare("UPDATE client SET mdp = :mdp, sel = :sel WHERE idClient = :id");

foreach ($clients as $c) {
    // Évite de re-hacher un mot de passe déjà au format Argon2id
    if (str_starts_with((string) $c['mdp'], '$argon2id$')) {
        continue;
    }

    $resultat = hasher_mdp_securise((string) $c['mdp']);
    $update->execute([
        'mdp' => $resultat['hash'],
        'sel' => $resultat['sel'],
        'id'  => $c['idClient'],
    ]);
}

echo "Migration des mots de passe terminée.\n";