
<?php
require "config.php";

$message = "";
$success = false;

// Récupérer le match
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "match_id", FILTER_VALIDATE_INT);
}

if (!$id) {
    $stmt = $pdo->query(
        "SELECT id FROM matchs ORDER BY date_match ASC LIMIT 1"
    );
    $id = $stmt->fetchColumn();
}

if (!$id) {
    die("Aucun match disponible.");
}

$stmt = $pdo->prepare("SELECT * FROM matchs WHERE id = ?");
$stmt->execute([$id]);
$match = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$match) {
    die("Match introuvable.");
}

$max = $match["type_match"] === "5vs5" ? 10 : 12;

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $classe = trim($_POST["classe"] ?? "");

    if ($nom === "" || $prenom === "" || $classe === "") {
        $message = "Remplis tous les champs.";
    } else {
        try {
            $pdo->beginTransaction();

            // Verrouiller le match pendant l'inscription
            $stmt = $pdo->prepare(
                "SELECT id FROM matchs WHERE id = ? FOR UPDATE"
            );
            $stmt->execute([$id]);

            if (!$stmt->fetch()) {
                throw new Exception("Match introuvable.");
            }

            // Vérifier si le joueur existe déjà
            $stmt = $pdo->prepare(
                "SELECT statut FROM inscriptions
                 WHERE match_id = ? AND nom = ?
                 AND prenom = ? AND classe = ?"
            );
            $stmt->execute([$id, $nom, $prenom, $classe]);
            $existant = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existant) {
                if ($existant["statut"] === "bloque") {
                    throw new Exception(
                        "Tu ne peux pas participer à ce match."
                    );
                }

                throw new Exception(
                    "Tu es déjà inscrit à ce match."
                );
            }

            // Vérifier les places disponibles
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM inscriptions
                 WHERE match_id = ? AND statut = 'inscrit'"
            );
            $stmt->execute([$id]);
            $nombre = (int) $stmt->fetchColumn();

            if ($nombre >= $max) {
                throw new Exception("Désolé, le match est complet.");
            }

            // Ajouter le joueur
            $stmt = $pdo->prepare(
                "INSERT INTO inscriptions
                 (match_id, nom, prenom, classe, statut)
                 VALUES (?, ?, ?, ?, 'inscrit')"
            );

            $stmt->execute([$id, $nom, $prenom, $classe]);

            $pdo->commit();

            $success = true;
            $message = "Inscription réussie !";

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $message = $e->getMessage();
        }
    }
}

// Nombre de joueurs inscrits
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM inscriptions
     WHERE match_id = ? AND statut = 'inscrit'"
);
$stmt->execute([$id]);
$nombre = (int) $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription au match</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="match-card">

        <h1>Inscription au match ⚽</h1>

        <p>
            Match :
            <?= htmlspecialchars($match["type_match"]) ?>
        </p>

        <p>
            Date :
            <?= htmlspecialchars($match["date_match"]) ?>
        </p>

        <p>
            Lieu :
            <?= htmlspecialchars($match["lieu"]) ?>
        </p>

        <p>
            Prix : 10 DH
        </p>

        <p>
            Places :
            <?= $nombre ?> / <?= $max ?>
        </p>

        <?php if ($message !== ""): ?>
            <p style="color: <?= $success ? '#31c76a' : '#ff7777' ?>;">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <?php if (!$success && $nombre < $max): ?>

            <form method="POST" action="inscription.php">

                <input type="hidden" name="match_id"
                       value="<?= (int)$id ?>">

                <label>Nom :</label>
                <input type="text" name="nom"
                       placeholder="Entrez votre nom"
                       required>

                <label>Prénom :</label>
                <input type="text" name="prenom"
                       placeholder="Entrez votre prénom"
                       required>

                <label>Classe :</label>
                <input type="text" name="classe"
                       placeholder="Exemple : 2IIR"
                       required>

                <button type="submit" class="btn">
                    S'inscrire
                </button>

            </form>

        <?php elseif ($nombre >= $max): ?>

            <h2 style="color:#ff7777;">MATCH COMPLET</h2>

        <?php endif; ?>

        <br>

        <a href="index.php" class="btn">
            Retour à l'accueil
        </a>

    </div>

</div>

</body>
</html>
