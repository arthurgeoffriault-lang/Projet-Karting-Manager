
<?php

session_start();

require_once "connexion.php";

// Récupérer les sessions et les circuits
$sql = "SELECT
            s.id_session,
            s.date_heure_session,
            s.prix,
            s.capacite,
            s.statut,
            c.nom AS nom_circuit
        FROM SESSION s
        INNER JOIN CIRCUIT c
            ON s.id_circuit = c.id_circuit
        ORDER BY s.date_heure_session ASC";

$requete = $bdd->query($sql);

$sessions = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Karting Manager</h1>
   
<nav>
    <a href="index.php">Accueil</a>
    <a href="reservation.php">Sessions</a>
    <a href="mes_reservations.php">Mes réservations</a>
    <a href="#">Classement</a>
    
    <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
    <a href="admin.php">Administration</a>
	<?php endif; ?>

    <?php if (isset($_SESSION["id_utilisateur"])): ?>

        Bonjour <?= htmlspecialchars($_SESSION["prenom"]) ?>

        <a href="deconnexion.php">Déconnexion</a>

    <?php else: ?>

        <a href="login.php">Connexion</a>
        <a href="inscription.php">Inscription</a>

    <?php endif; ?>
</nav>
    
    <hr>

    <h2>Bienvenue sur Karting Manager</h2>

    <p>
        Réservez vos sessions de karting
        et consultez les meilleurs temps.
    </p>

    <h2>Les sessions disponibles</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Circuit</th>
            <th>Prix</th>
            <th>Capacité</th>
            <th>Statut</th>
        </tr>

        <?php foreach ($sessions as $session): ?>

        <tr>
            <td>
                <?= date(
                    "d/m/Y",
                    strtotime($session["date_heure_session"])
                ) ?>
            </td>

            <td>
                <?= date(
                    "H:i",
                    strtotime($session["date_heure_session"])
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars($session["nom_circuit"]) ?>
            </td>

            <td>
                <?= number_format($session["prix"], 2, ",", " ") ?> €
            </td>

            <td>
                <?= (int) $session["capacite"] ?>
            </td>

            <td>
                <?= htmlspecialchars($session["statut"]) ?>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

    <?php if (empty($sessions)): ?>
        <p>Aucune session enregistrée pour le moment.</p>
    <?php endif; ?>

    <br>

    <p>Projet BTS SIO SLAM - Karting Manager</p>

</body>
</html>
