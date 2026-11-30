<?php

require_once "connexion.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || $prenom === "" ||
        $email === "" || $mot_de_passe === "") {

        $message = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Adresse email invalide.";

    } elseif (strlen($mot_de_passe) < 8) {

        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } else {

        // Vérifier si l'adresse email existe déjà
        $sql = "SELECT id_utilisateur
                FROM UTILISATEUR
                WHERE email = ?";

        $requete = $bdd->prepare($sql);
        $requete->execute([$email]);

        if ($requete->fetch()) {

            $message = "Cette adresse email est déjà utilisée.";

        } else {

            // Hacher le mot de passe
            $mot_de_passe_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            // Insérer le nouvel utilisateur
            $sql = "INSERT INTO UTILISATEUR
                    (nom, prenom, email, mot_de_passe, role)
                    VALUES (?, ?, ?, ?, ?)";

            $requete = $bdd->prepare($sql);

            try {
                $requete->execute([
                    $nom,
                    $prenom,
                    $email,
                    $mot_de_passe_hash,
                    "client"
                ]);

                header("Location: login.php?inscription=ok");
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $message = "Impossible de créer le compte.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription - Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Karting Manager</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="reservation.php">Sessions</a>
        <a href="#">Classement</a>
        <a href="login.php">Connexion</a>
    </nav>

    <hr>

    <h2>Créer un compte</h2>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post" action="inscription.php">

        <p>
            <label for="nom">Nom :</label><br>
            <input type="text" id="nom" name="nom"
                   maxlength="50" required>
        </p>

        <p>
            <label for="prenom">Prénom :</label><br>
            <input type="text" id="prenom" name="prenom"
                   maxlength="50" required>
        </p>

        <p>
            <label for="email">Email :</label><br>
            <input type="email" id="email" name="email"
                   maxlength="180" required>
        </p>

        <p>
            <label for="mot_de_passe">Mot de passe :</label><br>
            <input type="password" id="mot_de_passe"
                   name="mot_de_passe" minlength="8"
                   required>
        </p>

        <button type="submit">S'inscrire</button>

    </form>

    <p>
        Déjà inscrit ?
        <a href="login.php">Se connecter</a>
    </p>

    <hr>

    <p>Projet BTS SIO SLAM - Karting Manager</p>

</body>
</html>
