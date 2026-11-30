
<?php
session_start();

require_once "connexion.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: login.php");
    exit;
}

// Récupérer les réservations de l'utilisateur
$sql = "SELECT
            r.id_reservation,
            r.date_reservation,
            r.statut,
            c.nbrs_places,
            s.date_heure_session,
            s.prix,
            circuit.nom AS nom_circuit
        FROM RESERVATION r
        INNER JOIN concerner c
            ON r.id_reservation = c.id_reservation
        INNER JOIN SESSION s
            ON c.id_session = s.id_session
        INNER JOIN CIRCUIT circuit
            ON s.id_circuit = circuit.id_circuit
        WHERE r.id_utilisateur = ?
        ORDER BY r.date_reservation DESC";

$requete = $bdd->prepare($sql);
$requete->execute([$_SESSION["id_utilisateur"]]);

$reservations = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réservations - Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Karting Manager</h1>

<nav>
    <a href="index.php">Accueil</a>
    <a href="reservation.php">Sessions</a>
    <a href="#">Classement</a>
    <a href="mes_reservations.php">Mes réservations</a>
    <a href="deconnexion.php">Déconnexion</a>
</nav>

<hr>

<h2>Mes réservations</h2>

<?php if (empty($reservations)): ?>

    <p>Vous n'avez aucune réservation pour le moment.</p>

<?php else: ?>

    <table>
        <tr>
            <th>N° réservation</th>
            <th>Date de réservation</th>
            <th>Date de session</th>
            <th>Heure</th>
            <th>Circuit</th>
            <th>Places</th>
            <th>Prix total</th>
            <th>Statut</th>
        </tr>

        <?php foreach ($reservations as $reservation): ?>
            <tr>
                <td><?= $reservation["id_reservation"] ?></td>

                <td>
                    <?= date("d/m/Y", strtotime($reservation["date_reservation"])) ?>
                </td>

                <td>
                    <?= date("d/m/Y", strtotime($reservation["date_heure_session"])) ?>
                </td>

                <td>
                    <?= date("H:i", strtotime($reservation["date_heure_session"])) ?>
                </td>

                <td>
                    <?= htmlspecialchars($reservation["nom_circuit"]) ?>
                </td>

                <td>
                    <?= $reservation["nbrs_places"] ?>
                </td>

                <td>
                    <?= number_format(
                        $reservation["prix"] * $reservation["nbrs_places"],
                        2, ",", " "
                    ) ?> €
                </td>

                <td>
                    <?= htmlspecialchars($reservation["statut"]) ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

<?php endif; ?>

<br>

<p>Projet BTS SIO SLAM - Karting Manager</p>

</body>
</html>