<?php
// Définit le code de statut HTTP à 404 dès le début
http_response_code(404);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée (404) - Chanimalerie</title>

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="mesStyles.css">
</head>

<body class="bg-white d-flex flex-column min-vh-100">

    <main class="container my-auto py-5">
        <div class="text-center p-4 p-md-5 bg-light rounded-3 shadow-sm border-start border-5" style="border-color: #ffb4da !important;">
            <div class="py-3">
                <div class="mb-3">
                    <span class="badge rounded-pill alert-pink px-3 py-2 fs-6 shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Erreur 404
                    </span>
                </div>

                <p class="display-1 fw-bold titre-stroke mb-2">404</p>

                <h1 class="h2 fw-bold text-dark mb-3">
                    Oups, page introuvable
                </h1>

                <p class="col-md-8 fs-5 text-muted mx-auto mb-4">
                    La ressource que vous recherchez n'existe pas ou a été déplacée.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                    <a href="index.php" class="btn btn-pink btn-lg shadow-sm">
                        <i class="bi bi-house-door-fill me-1"></i> Retour à l'accueil
                    </a>
                    <a href="index.php?page=produits" class="btn btn-pink btn-lg shadow-sm">
                        <i class="bi bi-shop me-1"></i> Voir la boutique
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>