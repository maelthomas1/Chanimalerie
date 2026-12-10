<?php
// Redirection vers l'accueil si aucune page n'est spécifiée
$page = $_GET["page"] ?? 'accueil';

// Vérification que le fichier correspondant existe, sinon redirection vers la page 404
if (!file_exists($page . ".php")) {
    require("404.php");
    exit;
}

include("header.php");

include($page . ".php");

include("footer.php");
?>