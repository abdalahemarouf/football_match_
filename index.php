
<?php
require "config.php";

$match = $pdo->query("SELECT * FROM matchs ORDER BY date_match ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

$inscrits = 0;
$places = 0;

if ($match) {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM inscriptions
         WHERE match_id = ? AND statut = 'inscrit'"
    );
    $stmt->execute([$match['id']]);
    $inscrits = (int)$stmt->fetchColumn();

    $places = $match['type_match'] == '5vs5' ? 10 : 12;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Football Match</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h2>⚽ Football Match</h2>
    <a href="login.php">Admin</a>
</header>

<main class="container">

    <h1>Organise ton Match</h1>
    <p class="subtitle">Le football entre amis, c'est mieux !</p>

    <?php if($match): ?>

    <div class="match-card">

        <h2>Prochain Match</h2>

        <p>📅 Date :
        <?= htmlspecialchars($match['date_match']) ?></p>

        <p>📍 Lieu :
        <?= htmlspecialchars($match['lieu']) ?></p>

        <p>🏆 Match :
        <?= htmlspecialchars($match['type_match']) ?></p>

        <p>💰 Prix : <?= $match['prix'] ?> DH</p>

        <p>👥 Joueurs :
        <?= $inscrits ?> / <?= $places ?></p>

        <div class="progress">
            <div style="width:<?= min(100, ($inscrits/$places)*100) ?>%"></div>
        </div>

        <?php if($inscrits < $places): ?>
            <a class="btn" href="inscription.php?id=<?= $match['id'] ?>">
                S'inscrire maintenant
            </a>
        <?php else: ?>
            <p class="full">❌ COMPLET - Plus de places</p>
        <?php endif; ?>

    </div>

    <?php else: ?>
        <p class="full">Aucun match disponible pour le moment.</p>
    <?php endif; ?>

</main>

<script src="js/script.js"></script>
</body>
</html>
