
<?php
session_start();

require_once "connexion.php";

// Vérifier si l'utilisateur est connecté et administrateur
if (!isset($_SESSION["id_utilisateur"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit;
}

// Supprimer une session
if (isset($_POST["supprimer_session"])) {

    $id_session = intval($_POST["id_session"]);

    // Vérifier si la session possède des réservations
    $sql = "SELECT COUNT(*) FROM concerner
            WHERE id_session = ?";

    $requete = $bdd->prepare($sql);
    $requete->execute([$id_session]);

    $nombre_reservations = $requete->fetchColumn();

    if ($nombre_reservations > 0) {

        $message = "Impossible de supprimer cette session : elle possède des réservations.";

    } else {

        $sql = "DELETE FROM SESSION WHERE id_session = ?";
        $requete = $bdd->prepare($sql);
        $requete->execute([$id_session]);

        header("Location: admin.php");
        exit;
    }
}

// Ajouter une session
if (isset($_POST["ajouter_session"])) {

    $id_circuit = intval($_POST["id_circuit"]);
    $date = $_POST["date_heure_session"];
    $capacite = intval($_POST["capacite"]);
    $prix = floatval($_POST["prix"]);

    $sql = "INSERT INTO SESSION
            (date_heure_session, capacite, prix, statut, id_circuit)
            VALUES (?, ?, ?, 'disponible', ?)";

    $requete = $bdd->prepare($sql);

    $requete->execute([
        $date,
        $capacite,
        $prix,
        $id_circuit
    ]);

    header("Location: admin.php");
    exit;
}

// Récupérer toutes les sessions
$sql = "SELECT s.*, c.nom AS nom_circuit
        FROM SESSION s
        INNER JOIN CIRCUIT c ON s.id_circuit = c.id_circuit
        ORDER BY s.date_heure_session DESC";

$requete = $bdd->query($sql);
$sessions = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration - Karting Manager</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Karting Manager - Administration</h1>

<nav>
    <a href="index.php">Accueil</a>
    <a href="reservation.php">Sessions</a>
    <a href="mes_reservations.php">Mes réservations</a>
    <a href="deconnexion.php">Déconnexion</a>
</nav>

<h2>Gestion des sessions</h2>

<!-- Afficher le message de suppression -->
<?php if (isset($message)): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<h3>Ajouter une session</h3>

<form method="POST">

    <label>Circuit :</label>

    <select name="id_circuit" required>

        <?php
        $circuits = $bdd->query("SELECT * FROM CIRCUIT");

        while ($circuit = $circuits->fetch()) {
        ?>

            <option value="<?= $circuit["id_circuit"] ?>">
                <?= htmlspecialchars($circuit["nom"]) ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Date et heure :</label>
    <input type="datetime-local" name="date_heure_session" required>

    <br><br>

    <label>Capacité :</label>
    <input type="number" name="capacite" min="1" required>

    <br><br>

    <label>Prix par personne (€) :</label>
    <input type="number" id="prix" name="prix"
           min="0" step="0.01" required>

    <br><br>

    <label>Nombre de personnes :</label>
    <input type="number" id="personnes" min="1" value="1">

    <br><br>

    <p>Prix total : <strong id="prix_total">0,00 €</strong></p>

    <button type="submit" name="ajouter_session">
        Ajouter la session
    </button>

</form>

<p>Bienvenue dans l'espace administrateur.</p>

<table>

    <tr>
        <th>ID</th>
        <th>Circuit</th>
        <th>Date et heure</th>
        <th>Capacité</th>
        <th>Prix</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($sessions as $session): ?>

        <tr>

            <td><?= $session["id_session"] ?></td>

            <td><?= htmlspecialchars($session["nom_circuit"]) ?></td>

            <td>
                <?= date("d/m/Y H:i", strtotime($session["date_heure_session"])) ?>
            </td>

            <td><?= $session["capacite"] ?></td>

            <td>
                <?= number_format($session["prix"], 2, ",", " ") ?> €
            </td>

            <td><?= htmlspecialchars($session["statut"]) ?></td>

            <td>

                <a href="modifier_session.php?id=<?= $session["id_session"] ?>">
                    Modifier
                </a>

                <form method="POST"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette session ?');">

                    <input type="hidden" name="id_session"
                           value="<?= $session["id_session"] ?>">

                    <button type="submit" name="supprimer_session">
                        Supprimer
                    </button>

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

<script>

const prix = document.getElementById("prix");
const personnes = document.getElementById("personnes");
const total = document.getElementById("prix_total");

function calculerPrix() {

    let prixUnitaire = parseFloat(prix.value) || 0;
    let nombrePersonnes = parseInt(personnes.value) || 0;

    let resultat = prixUnitaire * nombrePersonnes;

    total.textContent = resultat.toFixed(2).replace(".", ",") + " €";
}

prix.addEventListener("input", calculerPrix);
personnes.addEventListener("input", calculerPrix);

</script>

</body>
</html>