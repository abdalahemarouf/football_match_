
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

if ($joueur_id && $match_id) {
    $stmt = $pdo->prepare(
        "DELETE FROM inscriptions WHERE id = ? AND match_id = ?"
    );
    $stmt->execute([$joueur_id, $match_id]);
}

header("Location: joueurs.php?id=" . $match_id);
exit;
?>
