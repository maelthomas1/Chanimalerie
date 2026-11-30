<?php

declare(strict_types=1);

function hasher_mdp(string $mdp): string
{
    return password_hash($mdp, PASSWORD_DEFAULT);
}

// Configuration BDD (à adapter à ton environnement)
$dsn = 'mysql:host=localhost;dbname=chanimalerie;charset=utf8mb4';
$user = 'adminer';
$password = 'Poireau1';

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->beginTransaction();

    // Adapte le nom de la colonne mot de passe si ce n'est pas "mdp" (ex: mot_de_passe, password)
    $utilisateurs = $pdo->query('SELECT idUtilisateur, mdp FROM utilisateur')->fetchAll();

    $sqlUpdate = 'UPDATE utilisateur SET mdp = :mdp WHERE idUtilisateur = :id';
    $stmtUpdate = $pdo->prepare($sqlUpdate);

    $nbMisAJour = 0;

    foreach ($utilisateurs as $u) {
        $mdpActuel = (string) ($u['mdp'] ?? '');

        // Évite de re-hacher un mot de passe déjà haché avec password_hash()
        if ($mdpActuel === '' || password_get_info($mdpActuel)['algo'] !== null) {
            continue;
        }

        $stmtUpdate->execute([
            ':mdp' => hasher_mdp($mdpActuel),
            ':id'  => $u['idUtilisateur'],
        ]);
        $nbMisAJour++;
    }

    $pdo->commit();
    echo "Hachage terminé avec succès ({$nbMisAJour} ligne(s) mise(s) à jour sur " . count($utilisateurs) . ").\n";
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Erreur : " . $e->getMessage() . "\n";
}
?>