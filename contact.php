<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$saisie = $_SESSION['saisie'] ?? [];
unset($_SESSION['saisie']);
?>

<div class="container my-5">
    <div class="bg-pink bg-gradient text-white text-center rounded-3 p-2 mb-5 shadow">
        <h1 class="display-4 fw-bold mb-3">
            Contact - La Chanimalerie
        </h1>
    </div>

    <form id="contactForm" action="contact_exe.php" method="post" class="text-start w-75 mx-auto">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Prénom :</label>
                <input name="prenom" type="text" class="form-control" placeholder="Entrez votre prénom"
                       value="<?= htmlspecialchars($saisie['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom :</label>
                <input name="nom" type="text" class="form-control" placeholder="Entrez votre nom"
                       value="<?= htmlspecialchars($saisie['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Mail :</label>
                <input name="mail" type="email" class="form-control" placeholder="votreadresse@email.com"
                       value="<?= htmlspecialchars($saisie['mail'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone :</label>
                <input name="telephone" type="tel" class="form-control" placeholder="06 12 34 56 78"
                       value="<?= htmlspecialchars($saisie['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Sujet :</label>
            <input name="sujet" type="text" class="form-control" placeholder="Objet de votre message"
                   value="<?= htmlspecialchars($saisie['sujet'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Message :</label>
            <textarea name="message" rows="5" class="form-control" placeholder="Écrivez votre message ici..." required><?= htmlspecialchars($saisie['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <!-- Bloc Captcha demandé dans le TP -->
        <div class="mb-4 p-3 border rounded-3 bg-light">
            <label class="form-label fw-semibold">Vérification anti-bot :</label>
            <div class="captcha-container d-flex flex-wrap align-items-center gap-2">
                <canvas id="captchaCanvas" width="200" height="70" class="border rounded bg-white"></canvas>
                <button id="refreshBtn" type="button" class="btn btn-outline-secondary" title="Nouveau captcha">↻</button>
                <input type="text" id="userInput" class="form-control w-auto" placeholder="Entrez le texte" autocomplete="off" />
                <button id="validateBtn" type="button" class="btn btn-secondary">Valider</button>
                <p id="message" class="w-100 mb-0 mt-1 small fw-semibold"></p>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-pink btn-lg">Envoyer le message</button>
        </div>
    </form>
</div>