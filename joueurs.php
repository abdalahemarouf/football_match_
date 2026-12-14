
<?php
session_start();
require "config.php";

// Vérifier que l'utilisateur est Admin
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Récupérer l'identifiant du match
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

// Récupérer les joueurs
$stmt = $pdo->prepare(
    "SELECT * FROM inscriptions WHERE match_id = ? ORDER BY id DESC"
);
$stmt->execute([$id]);
$joueurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer les places
$max = $match["type_match"] === "5vs5" ? 10 : 12;

$inscrits = 0;
$bloques = 0;

foreach ($joueurs as $joueur) {
    if ($joueur["statut"] === "inscrit") {
        $inscrits++;
    } else {
        $bloques++;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des joueurs</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .table-container {
            overflow-x: auto;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1b2a21;
            color: white;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #405247;
            text-align: center;
        }

        th {
            background: #263c2e;
        }

        .action-form {
            display: inline-block;
            margin: 3px;
        }

        .btn-action {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            margin: 3px;
        }

        .btn-block {
            background: #d99b25;
        }

        .btn-delete {
            background: #d94343;
        }

        .status-inscrit {
            color: #31c76a;
            font-weight: bold;
        }

        .status-bloque {
            color: #ff7777;
            font-weight: bold;
        }

        .stats {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .stat-box {
            background: #263c2e;
            padding: 15px;
            border-radius: 10px;
            flex: 1;
            min-width: 120px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Gestion des joueurs ⚽</h1>

    <div class="match-card">

        <h2>Informations du match</h2>

        <p>
            Type :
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

        <div class="stats">

            <div class="stat-box">
                <h3><?= $inscrits ?> / <?= $max ?></h3>
                <p>Joueurs inscrits</p>
            </div>

            <div class="stat-box">
                <h3><?= $bloques ?></h3>
                <p>Joueurs bloqués</p>
            </div>

            <div class="stat-box">
                <h3><?= $max - $inscrits ?></h3>
                <p>Places disponibles</p>
            </div>

        </div>

        <h2>Liste des joueurs</h2>

        <?php if (count($joueurs) > 0): ?>

        <div class="table-container">

            <table>

                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Classe</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($joueurs as $j): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($j["nom"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($j["prenom"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($j["classe"]) ?>
                    </td>

                    <td>
                        <?php if ($j["statut"] === "inscrit"): ?>
                            <span class="status-inscrit">
                                Inscrit
                            </span>
                        <?php else: ?>
                            <span class="status-bloque">
                                Bloqué
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>

                        <!-- Bloquer / Débloquer -->
                        <form action="bloquer.php"
                              method="POST"
                              class="action-form">

                            <input type="hidden"
                                   name="joueur_id"
                                   value="<?= (int)$j["id"] ?>">

                            <input type="hidden"
                                   name="match_id"
                                   value="<?= (int)$id ?>">

                            <button type="submit"
                                    class="btn-action btn-block">

                                <?= $j["statut"] === "inscrit"
                                    ? "Bloquer"
                                    : "Débloquer" ?>

                            </button>

                        </form>

                        <!-- Supprimer -->
                        <form action="supprimer.php"
                              method="POST"
                              class="action-form"
                              onsubmit="return confirm('Supprimer ce joueur ?');">

                            <input type="hidden"
                                   name="joueur_id"
                                   value="<?= (int)$j["id"] ?>">

                            <input type="hidden"
                                   name="match_id"
                                   value="<?= (int)$id ?>">

                            <button type="submit"
                                    class="btn-action btn-delete">
                                Supprimer
                            </button>

                        </form>

                    </td>

                </tr>

                <?php endforeach; ?>

            </table>

        </div>

        <?php else: ?>

            <p>Aucun joueur inscrit pour le moment.</p>

        <?php endif; ?>

        <br>

        <a href="admin.php" class="btn">
            Retour au Dashboard
        </a>

    </div>

</div>

</body>
</html>
