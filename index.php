<?php
// Redirection vers l'accueil si aucune page n'est spécifiée
$page = $_GET["page"] ?? 'accueil';

// Vérifie si le fichier de la page demandée existe et n'est pas la page 404
if (!file_exists($page . ".php") || $page === '404') {
    require("404.php");
    exit;
}

include("header.php");

include($page . ".php");

include("footer.php");
?>