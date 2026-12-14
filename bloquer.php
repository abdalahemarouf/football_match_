
<?php
session_start();
require "config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit;
}

$joueur_id = filter_input(INPUT_POST, "joueur_id", FILTER_VALIDATE_INT);
$match_id = filter_input(INPUT_POST, "match_id", FILTER_VALIDATE_INT);

if (!$joueur_id || !$match_id) {
    die("Informations invalides");
}

// Vérifier le joueur et le match
$stmt = $pdo->prepare(
    "SELECT i.statut, m.type_match
     FROM inscriptions i
     JOIN matchs m ON i.match_id = m.id
     WHERE i.id = ? AND i.match_id = ?"
);
$stmt->execute([$joueur_id, $match_id]);
$joueur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$joueur) {
    die("Joueur introuvable");
}

if ($joueur["statut"] === "inscrit") {
    // Bloquer le joueur
    $stmt = $pdo->prepare(
        "UPDATE inscriptions SET statut = 'bloque'
         WHERE id = ? AND match_id = ?"
    );
    $stmt->execute([$joueur_id, $match_id]);

} else {
    // Vérifier les places avant de débloquer
    $max = $joueur["type_match"] === "5vs5" ? 10 : 12;

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM inscriptions
         WHERE match_id = ? AND statut = 'inscrit'"
    );
    $stmt->execute([$match_id]);
    $nombre = (int) $stmt->fetchColumn();

    if ($nombre >= $max) {
        die("Impossible : le match est complet !");
    }

    $stmt = $pdo->prepare(
        "UPDATE inscriptions SET statut = 'inscrit'
         WHERE id = ? AND match_id = ?"
    );
    $stmt->execute([$joueur_id, $match_id]);
}

header("Location: joueurs.php?id=" . $match_id);
exit;
?>
