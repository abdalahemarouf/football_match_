
<?php
session_start();
require "config.php";

// Vérifier Admin
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Récupérer ID du match
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Match invalide");
}

// Récupérer le match
$stmt = $pdo->prepare("SELECT * FROM matchs WHERE id = ?");
$stmt->execute([$id]);
$match = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    die("Match introuvable");
}

// Modifier le match
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = $_POST["date_match"] ?? "";
    $lieu = trim($_POST["lieu"] ?? "");
    $type = $_POST["type_match"] ?? "";

    if (
        $date !== "" &&
        $lieu !== "" &&
        in_array($type, ["5vs5", "6vs6"], true)
    ) {
        $stmt = $pdo->prepare(
            "UPDATE matchs
             SET date_match = ?, lieu = ?, type_match = ?
             WHERE id = ?"
        );

        $stmt->execute([$date, $lieu, $type, $id]);

        header("Location: admin.php");
        exit;

    } else {
        $message = "Vérifie les informations.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Match</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="match-card">

        <h1>Modifier le Match ⚽</h1>

        <?php if ($message !== ""): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Date du match</label>
            <input
                type="date"
                name="date_match"
                value="<?= htmlspecialchars($match["date_match"]) ?>"
                required
            >

            <label>Lieu</label>
            <input
                type="text"
                name="lieu"
                value="<?= htmlspecialchars($match["lieu"]) ?>"
                required
            >

            <label>Type de match</label>
            <select name="type_match" required>

                <option value="5vs5"
                    <?= $match["type_match"] == "5vs5" ? "selected" : "" ?>>
                    5vs5
                </option>

                <option value="6vs6"
                    <?= $match["type_match"] == "6vs6" ? "selected" : "" ?>>
                    6vs6
                </option>

            </select>

            <button type="submit" class="btn">
                Enregistrer les modifications
            </button>

        </form>

        <br>

        <a href="admin.php" class="btn">
            Retour
        </a>

    </div>

</div>

</body>
</html>

