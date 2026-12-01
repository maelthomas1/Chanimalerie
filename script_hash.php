<?php
require_once __DIR__ . '/info_bdd.php';
require_once __DIR__ . '/gestion_secret.php';

$stmt = $pdo->query("SELECT idUtilisateur, mdp FROM utilisateur");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$update = $pdo->prepare("UPDATE utilisateur SET mdp = :mdp, sel = :sel WHERE idUtilisateur = :id");

foreach ($utilisateurs as $u) {
    // Évite de re-hacher un mot de passe déjà au format Argon2id
    if (str_starts_with((string) $u['mdp'], '$argon2id$')) {
        continue;
    }

    $resultat = hasher_mdp_securise((string) $u['mdp']);
    $update->execute([
        'mdp' => $resultat['hash'],
        'sel' => $resultat['sel'],
        'id'  => $u['idUtilisateur'],
    ]);
}

echo "Migration des mots de passe terminée.\n";