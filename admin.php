
<?php
session_start();
require "config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $date = $_POST["date_match"] ?? "";
    $lieu = trim($_POST["lieu"] ?? "");
    $type = $_POST["type_match"] ?? "";

    if (
        $date &&
        $lieu !== "" &&
        in_array($type, ["5vs5", "6vs6"], true)
    ) {
        $stmt = $pdo->prepare(
            "INSERT INTO matchs (date_match, lieu, type_match)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$date, $lieu, $type]);

        $message = "Match ajouté avec succès !";
    } else {
        $message = "Vérifie les informations.";
    }
}

$matchs = $pdo->query(
    "SELECT * FROM matchs ORDER BY date_match DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
<h2>Admin Dashboard</h2>
<a href="logout.php">Déconnexion</a>
</header>

<div class="container">

<div class="match-card">

<h1>Ajouter un Match</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

<label>Date</label>
<input type="date" name="date_match" required>

<label>Lieu</label>
<input type="text" name="lieu" required>

<label>Type de Match</label>

<select name="type_match" required>
<option value="5vs5">5 VS 5</option>
<option value="6vs6">6 VS 6</option>
</select>

<button class="btn">Ajouter Match</button>

</form>

</div>

<h2 style="margin-top:35px">Mes Matchs</h2>

<?php foreach ($matchs as $m): ?>

<div class="match-card" style="margin-top:20px">

<h2><?= htmlspecialchars($m["type_match"]) ?></h2>

<p>Date : <?= htmlspecialchars($m["date_match"]) ?></p>

<p>Lieu : <?= htmlspecialchars($m["lieu"]) ?></p>

<a class="btn" href="modifier.php?id=<?= $m["id"] ?>">
Modifier
</a>

<a class="btn" href="joueurs.php?id=<?= $m["id"] ?>">
Voir les joueurs
</a>

</div>

<?php endforeach; ?>

</div>
</body>
</html>
