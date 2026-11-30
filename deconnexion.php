<?php

session_start();

// Vider les informations de session
$_SESSION = [];

// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $parametres = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $parametres["path"],
        $parametres["domain"],
        $parametres["secure"],
        $parametres["httponly"]
    );
}

// Détruire la session
session_destroy();

// Retourner à l'accueil
header("Location: index.php");
exit;
?>