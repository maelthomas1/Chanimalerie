<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

function recuperer_poivre(): string
{
    return $_ENV['APP_PEPPER']
        ?? $_SERVER['APP_PEPPER']
        ?? (getenv('APP_PEPPER') ?: '');
}

function recuperer_cle_chiffrement(): string
{
    return $_ENV['cle_chiffrement']
        ?? $_SERVER['cle_chiffrement']
        ?? (getenv('cle_chiffrement') ?: '');
}

/**
 * Génère un sel aléatoire (32 caractères hexadécimaux)
 */
function generer_sel(): string
{
    return bin2hex(random_bytes(16));
}

/**
 * Hache un mot de passe avec sel + poivre (HMAC-SHA256) puis Argon2id
 * Retourne ['sel' => ..., 'hash' => ...]
 */
function hasher_mdp_securise(string $mdp, ?string $pepper = null): array
{
    $pepper = $pepper ?? recuperer_poivre();
    $salt = generer_sel();
    $prepared = hash_hmac('sha256', $salt . $mdp, $pepper);
    $hash = password_hash($prepared, PASSWORD_ARGON2ID);

    return [
        'sel' => $salt,
        'hash' => $hash,
    ];
}

/**
 * Vérifie si le mot de passe correspond au hash stocké avec le sel et le poivre
 */
function verifier_mdp(string $mdp, string $salt, string $hash, ?string $pepper = null): bool
{
    $pepper = $pepper ?? recuperer_poivre();
    $prepared = hash_hmac('sha256', $salt . $mdp, $pepper);

    return password_verify($prepared, $hash);
}

/**
 * Chiffre une donnée en utilisant la clé de chiffrement (AES-256-CBC)
 */
function chiffrer_donnee(string $donnee, string $cle_chiffrement): string
{
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $donnee_chiffree = openssl_encrypt($donnee, 'aes-256-cbc', $cle_chiffrement, 0, $iv);
    return base64_encode($iv . $donnee_chiffree);
}

/**
 * Déchiffre une donnée en utilisant la clé de chiffrement (AES-256-CBC)
 */
function dechiffrer_donnee(string $donnee_chiffree, string $cle_chiffrement): string
{
    $donnee_decodee = base64_decode($donnee_chiffree, true);
    if ($donnee_decodee === false) {
        return '';
    }

    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    if (strlen($donnee_decodee) <= $iv_length) {
        return '';
    }

    $iv = substr($donnee_decodee, 0, $iv_length);
    $ciphertext = substr($donnee_decodee, $iv_length);
    $dechiffre = openssl_decrypt($ciphertext, 'aes-256-cbc', $cle_chiffrement, 0, $iv);

    return $dechiffre === false ? '' : $dechiffre;
}