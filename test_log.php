<?php
echo "Fichier ini chargé : " . php_ini_loaded_file() . "<br>";
echo "Destination des logs : " . ini_get('error_log') . "<br>";
echo "log_errors activé : " . ini_get('log_errors') . "<br>";

$res = error_log("Test d'écriture directe depuis PHP");
var_dump($res); // Doit afficher bool(true)
