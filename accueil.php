<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("location:index.php?page=connexion&erreur=Il faut être authentifié pour accéder à la partie administration");
    exit();
}

require_once "./info_bdd.php";
require_once "./gestion_secret.php";

$cleChiffrement = $cle_chiffrement ?? '';

$requeteSQL = "SELECT idUtilisateur, login, nom, prenom, role FROM utilisateur";
$reponse = $pdo->query($requeteSQL);
$liste_utilisateurs = $reponse->fetchAll(PDO::FETCH_ASSOC);

$prenomSession = $_SESSION['user']['prenom'] ?? '';
$roleSession = $_SESSION['user']['role'] ?? '';
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10 text-center">

            <h2 class="mb-4">Administration <i class="bi bi-person-fill-gear"></i></h2>

            <div class="alert alert-pink shadow-sm mb-5">
                <h4>
                    Bienvenue <?php echo htmlspecialchars($prenomSession, ENT_QUOTES, 'UTF-8'); ?>
                    - Rôle : <?php echo htmlspecialchars($roleSession, ENT_QUOTES, 'UTF-8'); ?>
                </h4>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Login</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Rôle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste_utilisateurs as $user): ?>
                            <?php
                            $login = dechiffrer_donnee($user['login'], $cleChiffrement);
                            $nom = dechiffrer_donnee($user['nom'], $cleChiffrement);
                            $prenom = dechiffrer_donnee($user['prenom'], $cleChiffrement);
                            $role = dechiffrer_donnee($user['role'], $cleChiffrement);
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($login, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="container my-5">
                <h2 class="mb-4">Tableau de bord administration</h2>
                <div class="row">
                    <div class="">
                        <a href="index.php?page=gestionCommandes" class="btn btn-pink btn-lg w-100 p-4 shadow">
                            <i class="bi bi-truck"></i><br>Gestion des commandes
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>