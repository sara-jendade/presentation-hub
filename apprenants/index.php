<?php

require __DIR__ . '/../config/database.php';

$sql = "SELECT id, nom, prenom, email, classe
        FROM apprenants
        ORDER BY nom";

$apprenants = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants - VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>

        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>

<main class="container">

    <div class="page-head">
        <div>
            <h1>Apprenants</h1>
            <p class="subtitle">Les apprenants de la classe.</p>
        </div>

        <a class="btn" href="create.php">+ Ajouter un apprenant</a>
    </div>

    <section class="card table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Classe</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($apprenants as $apr): ?>

                    <tr>
                        <td><?= htmlspecialchars($apr['nom']) ?></td>
                        <td><?= htmlspecialchars($apr['prenom']) ?></td>
                        <td><?= htmlspecialchars($apr['email']) ?></td>
                        <td>
                            <span class="badge">
                                <?= htmlspecialchars($apr['classe']) ?>
                            </span>
                        </td>

                        <td class="actions">

                            <a class="btn btn-light btn-sm"
                               href="edit.php?id=<?= $apr['id'] ?>">
                                Modifier
                            </a>

                            <form method="post" action="delete.php">
                                <input type="hidden" name="id" value="<?= $apr['id'] ?>">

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