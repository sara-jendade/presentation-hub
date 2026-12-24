<?php

require __DIR__ . '/../config/database.php';

$sql = 'SELECT
            s.id,
            s.titre,
            s.categorie,
            s.difficulte,
            f.nom,
            f.prenom
        FROM sujets AS s
        LEFT JOIN formateurs AS f
        ON s.formateur_id = f.id
        ORDER BY s.titre';

$sujets = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>

        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>

<main class="container">

    <div class="page-head">
        <div>
            <h1>Sujets de veille</h1>
            <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
        </div>

        <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
    </div>

    <section class="card table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Difficulté</th>
                    <th>Proposé par</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($sujets as $sujet): ?>

                    <tr>
                        <td><?= htmlspecialchars($sujet['titre']) ?></td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars($sujet['categorie']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars((string) $sujet['difficulte']) ?>
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars($sujet['prenom'] . ' ' . $sujet['nom']) ?>
                        </td>

                        <td class="actions">

                            <a class="btn btn-light btn-sm"
                               href="../sujets/edit.php?id=<?= $sujet['id'] ?>">
                                Modifier
                            </a>

                            <form method="post" action="delete.php">
                                <input type="hidden" name="id" value="<?= $sujet['id'] ?>">

                                <button class="btn btn-danger btn-sm" type="submit">
                                    Supprimer
                                </button>
                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </section>

</main>

<footer class="footer">
    VeilleHub · gestion des veilles de la classe
</footer>

</body>
</html>