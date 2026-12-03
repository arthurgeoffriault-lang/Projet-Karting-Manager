<?php
session_start();

require_once "connexion.php";

// Vérifier que l'utilisateur est administrateur
if (!isset($_SESSION["id_utilisateur"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit;
}

// Récupérer l'identifiant de la session
if (!isset($_GET["id"])) {
    header("Location: admin.php");
    exit;
}

$id_session = intval($_GET["id"]);

// Modifier la session
if (isset($_POST["modifier"])) {
    
    $id_circuit = intval($_POST["id_circuit"]);
    $date = $_POST["date_heure_session"];
    $capacite = intval($_POST["capacite"]);
    $prix = floatval($_POST["prix"]);
    $statut = $_POST["statut"];
    
    $sql = "UPDATE SESSION
            SET date_heure_session = ?,
                capacite = ?,
                prix = ?,
                statut = ?,
                id_circuit = ?
            WHERE id_session = ?";
    
    $requete = $bdd->prepare($sql);
    $requete->execute([
        $date,
        $capacite,
        $prix,
        $statut,
        $id_circuit,
        $id_session
    ]);
    
    header("Location: admin.php");
    exit;
}

// Récupérer les informations de la session
$requete = $bdd->prepare("SELECT * FROM SESSION WHERE id_session = ?");
$requete->execute([$id_session]);
$session = $requete->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    header("Location: admin.php");
    exit;
}

// Récupérer les circuits
$circuits = $bdd->query("SELECT * FROM CIRCUIT")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier une session</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Karting Manager</h1>

<h2>Modifier une session</h2>

<form method="POST">

    <label>Circuit :</label>

    <select name="id_circuit" required>
        <?php foreach ($circuits as $circuit): ?>
            <option value="<?= $circuit["id_circuit"] ?>"
                <?= $circuit["id_circuit"] == $session["id_circuit"] ? "selected" : "" ?>>
                <?= htmlspecialchars($circuit["nom"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Date et heure :</label>
    <input type="datetime-local"
           name="date_heure_session"
           value="<?= date('Y-m-d\TH:i', strtotime($session['date_heure_session'])) ?>"
           required>

    <br><br>

    <label>Capacité :</label>
    <input type="number" name="capacite"
           min="1" value="<?= $session["capacite"] ?>" required>

    <br><br>

    <label>Prix par personne :</label>
    <input type="number" name="prix"
           min="0" step="0.01"
           value="<?= $session["prix"] ?>" required>

    <br><br>

    <label>Statut :</label>

    <select name="statut">
        <option value="disponible"
            <?= $session["statut"] == "disponible" ? "selected" : "" ?>>
            Disponible
        </option>

        <option value="complète"
            <?= $session["statut"] == "complète" ? "selected" : "" ?>>
            Complète
        </option>

        <option value="annulée"
            <?= $session["statut"] == "annulée" ? "selected" : "" ?>>
            Annulée
        </option>
    </select>

    <br><br>

    <button type="submit" name="modifier">
        Enregistrer les modifications
    </button>

</form>

<br>

<a href="admin.php">Retour à l'administration</a>

</body>
</html>