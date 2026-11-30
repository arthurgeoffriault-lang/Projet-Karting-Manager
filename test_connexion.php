<?php
require_once "connexion.php";

echo "Connexion à MySQL réussie !";

$requete = $bdd->query("SHOW TABLES");

foreach ($requete as $table) {
    echo "<p>" . htmlspecialchars($table[0]) . "</p>";
}
?>