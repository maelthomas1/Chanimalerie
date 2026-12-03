<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "./info_bdd.php";
require_once "./gestion_secret.php";

if (!isset($_SESSION["user"])) {
    header("location:index.php?page=connexion&erreur=Il faut être authentifié pour accéder à la partie administration"); // TODO : afficher que après première connexion
    exit();
}

if (!isset($_SESSION["user"]["role"]) || dechiffrer_donnee($_SESSION["user"]["role"], $_ENV["cle_chiffrement"]) !== "adm") {
    header("location:index.php?page=connexion&erreur=Vous n'avez pas les droits pour accéder à la partie administration");
    exit();
}

$connecte = true;
$prenomClair = "";
$roleClair = "";

$requeteSQL = "SELECT idUtilisateur, login, nom, prenom, role FROM utilisateur";

// Exécution de la requête
$reponse = $pdo->query($requeteSQL);
$liste_utilisateurs = $reponse->fetchall(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10 text-center">

            <h2 class="mb-4">Administration <i class="bi bi-person-fill-gear"></i></h2>

            <div class="alert alert-pink shadow-sm mb-5">
                <h4>Bienvenue <?= dechiffrer_donnee($_SESSION["user"]["prenom"], $_ENV["cle_chiffrement"]) ?> - Rôle : <?=  dechiffrer_donnee($_SESSION["user"]['role'], $_ENV['cle_chiffrement']) ?></h4>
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
                        <?php foreach ($liste_utilisateurs as $utilisateur): ?>
                            <tr>
                                <td><?php echo $utilisateur['login'] ?></td>
                                <td><?php echo dechiffrer_donnee($utilisateur['nom'], $_ENV['cle_chiffrement']) ?></td>
                                <td><?php echo dechiffrer_donnee($utilisateur['prenom'], $_ENV['cle_chiffrement']) ?></td>
                                <?php $roleClair = dechiffrer_donnee($utilisateur['role'], $_ENV['cle_chiffrement']); ?>
                                <td>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($roleClair, ENT_QUOTES, 'UTF-8'); ?></span>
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