<?php

session_start();
require_once "connexion.php";

$message = "";

if (isset($_GET["inscription"]) && $_GET["inscription"] === "ok") {
    $message = "Inscription réussie ! Connectez-vous.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($email === "" || $mot_de_passe === "") {
        $message = "Tous les champs sont obligatoires.";
    } else {

        // Rechercher l'utilisateur dans MySQL
        $sql = "SELECT id_utilisateur, nom, prenom,
                       email, mot_de_passe, role
                FROM UTILISATEUR
                WHERE email = ?";

        $requete = $bdd->prepare($sql);
        $requete->execute([$email]);

        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        // Vérifier le mot de passe
        if ($utilisateur &&
            password_verify(
                $mot_de_passe,
                $utilisateur["mot_de_passe"]
            )) {

            // Sécuriser la session
            session_regenerate_id(true);

            // Enregistrer l'utilisateur connecté
            $_SESSION["id_utilisateur"] =
                $utilisateur["id_utilisateur"];

            $_SESSION["nom"] = $utilisateur["nom"];
            $_SESSION["prenom"] = $utilisateur["prenom"];
            $_SESSION["role"] = $utilisateur["role"];

            // Redirection vers l'accueil
            header("Location: index.php");
            exit;

        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Karting Manager</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="reservation.php">Sessions</a>
        <a href="#">Classement</a>
        <a href="login.php">Connexion</a>
        <a href="inscription.php">Inscription</a>
    </nav>

    <hr>

    <h2>Connexion</h2>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">

        <p>
            <label for="email">Email :</label><br>
            <input type="email"
                   id="email"
                   name="email"
                   required>
        </p>

        <p>
            <label for="mot_de_passe">Mot de passe :</label><br>
            <input type="password"
                   id="mot_de_passe"
                   name="mot_de_passe"
                   required>
        </p>

        <button type="submit">Se connecter</button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="inscription.php">S'inscrire</a>
    </p>

    <hr>

    <p>Projet BTS SIO SLAM - Karting Manager</p>

</body>
</html>
