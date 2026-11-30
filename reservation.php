
<?php

session_start();
require_once "connexion.php";

$message = "";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["id_utilisateur"])) {
    header("Location: login.php");
    exit;
}

// Traitement de la réservation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["places"]) || !is_array($_POST["places"])) {
        $message = "Veuillez sélectionner au moins une session.";
    } else {

        $places_selectionnees = $_POST["places"];
        $sessions_a_reserver = [];

        // Vérifier les sessions sélectionnées
        foreach ($places_selectionnees as $id_session => $nombre_places) {

            $id_session = (int) $id_session;
            $nombre_places = (int) $nombre_places;

            if ($nombre_places > 0) {
                $sessions_a_reserver[$id_session] = $nombre_places;
            }
        }

        if (empty($sessions_a_reserver)) {
            $message = "Veuillez sélectionner au moins une place.";
        } else {

            try {

                $bdd->beginTransaction();

                // Vérifier les sessions et les places disponibles
                foreach ($sessions_a_reserver as $id_session => $nombre_places) {

                    $sql = "SELECT s.capacite,
                            COALESCE(SUM(c.nbrs_places), 0) AS places_reservees
                            FROM SESSION s
                            LEFT JOIN concerner c
                                ON s.id_session = c.id_session
                            WHERE s.id_session = ?
                            AND s.statut = 'disponible'
                            AND s.date_heure_session > NOW()
                            GROUP BY s.id_session
                            FOR UPDATE";

                    $requete = $bdd->prepare($sql);
                    $requete->execute([$id_session]);

                    $session = $requete->fetch(PDO::FETCH_ASSOC);

                    if (!$session) {
                        throw new Exception("Une session n'est plus disponible.");
                    }

                    $places_restantes =
                        $session["capacite"] - $session["places_reservees"];

                    if ($nombre_places > $places_restantes) {
                        throw new Exception("Pas assez de places disponibles.");
                    }
                }
                

                // Créer la réservation
                // Créer la réservation
                $sql = "INSERT INTO RESERVATION
        (date_reservation, statut, id_utilisateur)
        VALUES (NOW(), 'confirmée', ?)";
                
                $requete = $bdd->prepare($sql);
                
                $requete->execute([
                    $_SESSION["id_utilisateur"]
                ]);
                
                $id_reservation = $bdd->lastInsertId();

                // Associer les sessions à la réservation
                $sql = "INSERT INTO concerner
                        (id_reservation, id_session, nbrs_places)
                        VALUES (?, ?, ?)";

                $requete = $bdd->prepare($sql);

                foreach ($sessions_a_reserver as $id_session => $nombre_places) {

                    $requete->execute([
                        $id_reservation,
                        $id_session,
                        $nombre_places
                    ]);
                }

                // Valider les opérations
                $bdd->commit();

                $message = "Votre réservation a été enregistrée avec succès !";

            } catch (Exception $e) {

                if ($bdd->inTransaction()) {
                    $bdd->rollBack();
                }

                $message = $e->getMessage();
            }
        }
    }
}

// Récupérer les sessions disponibles
$sql = "SELECT
            s.id_session,
            s.date_heure_session,
            s.prix,
            s.capacite,
            c.nom AS nom_circuit
        FROM SESSION s
        INNER JOIN CIRCUIT c
            ON s.id_circuit = c.id_circuit
        WHERE s.statut = 'disponible'
        AND s.date_heure_session > NOW()
        ORDER BY s.date_heure_session ASC";

$requete = $bdd->query($sql);
$sessions = $requete->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Réservation - Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Karting Manager</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="reservation.php">Sessions</a>
        <a href="#">Classement</a>

        <?php if (isset($_SESSION["id_utilisateur"])): ?>

            Bonjour <?= htmlspecialchars($_SESSION["prenom"]) ?>
            <a href="deconnexion.php">Déconnexion</a>

        <?php else: ?>

            <a href="login.php">Connexion</a>
            <a href="inscription.php">Inscription</a>

        <?php endif; ?>
    </nav>

    <hr>

    <h2>Réserver une session de karting</h2>

    <p>
        Choisissez le nombre de places pour chaque session.
    </p>

    <?php if ($message !== ""): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form action="reservation.php" method="post">

        <table>

            <tr>
                <th>Date</th>
                <th>Heure</th>
                <th>Circuit</th>
                <th>Prix</th>
                <th>Capacité</th>
                <th>Nombre de places</th>
            </tr>

            <?php foreach ($sessions as $session): ?>

                <tr>

                    <td>
                        <?= date("d/m/Y",
                            strtotime($session["date_heure_session"])) ?>
                    </td>

                    <td>
                        <?= date("H:i",
                            strtotime($session["date_heure_session"])) ?>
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
                        <input
                            type="number"
                            name="places[<?= (int) $session["id_session"] ?>]"
                            value="0"
                            min="0"
                            max="<?= (int) $session["capacite"] ?>"
                        >
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <?php if (empty($sessions)): ?>

            <p>Aucune session disponible.</p>

        <?php else: ?>

            <br>

            <button type="submit">
                Valider la réservation
            </button>

        <?php endif; ?>

    </form>

    <br>

    <p>Projet BTS SIO SLAM - Karting Manager</p>

</body>
</html>
