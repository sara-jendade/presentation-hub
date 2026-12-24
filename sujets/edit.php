<?php

require __DIR__ . '/../config/database.php';

$id = $_GET['id'];

// Récupérer le sujet
$sql = "SELECT * FROM sujets WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$sujet = $stmt->fetch();

// Récupérer les formateurs
$formateurs = $pdo->query("SELECT * FROM formateurs")->fetchAll();

$errors = [];

if (!$sujet) {
    die("Sujet introuvable.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $categorie = $_POST['categorie'];
    $difficulte = $_POST['difficulte'];
    $formateur_id = $_POST['formateur_id'];
    $description = trim($_POST['description']);

    if (empty($titre) || empty($categorie) || empty($difficulte) || empty($formateur_id)) {
        $errors[] = "Tous les champs obligatoires doivent être remplis.";
    }

    if (empty($errors)) {

        $sql = "UPDATE sujets
                SET titre = ?, categorie = ?, difficulte = ?, description = ?, formateur_id = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titre, $categorie, $difficulte, $description, $formateur_id, $id]);

        header("Location: index.php");
        exit;
    }

    $sujet = $_POST;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>

        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>

<main class="container">

    <div class="page-head">
        <div>
            <h1>Modifier un sujet</h1>
            <p class="subtitle">Mettre à jour les informations du sujet.</p>
        </div>

        <a class="btn btn-light" href="index.php">← Retour à la liste</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <form class="form" method="post">

            <div>
                <label for="titre">Titre</label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    value="<?= htmlspecialchars($sujet['titre']) ?>"
                >
            </div>

            <div class="form-row">

                <div>
                    <label for="categorie">Catégorie</label>

                    <select id="categorie" name="categorie">
                        <option value="front" <?= $sujet['categorie'] === 'front' ? 'selected' : '' ?>>Frontend</option>
                        <option value="back" <?= $sujet['categorie'] === 'back' ? 'selected' : '' ?>>Backend</option>
                        <option value="bdd" <?= $sujet['categorie'] === 'bdd' ? 'selected' : '' ?>>Base de données</option>
                        <option value="outils" <?= $sujet['categorie'] === 'outils' ? 'selected' : '' ?>>Outils</option>
                        <option value="soft_skills" <?= $sujet['categorie'] === 'soft_skills' ? 'selected' : '' ?>>Soft skills</option>
                    </select>
                </div>

                <div>
                    <label for="difficulte">Difficulté</label>

                    <select id="difficulte" name="difficulte">
                        <option value="1" <?= $sujet['difficulte'] == 1 ? 'selected' : '' ?>>1 · Facile</option>
                        <option value="2" <?= $sujet['difficulte'] == 2 ? 'selected' : '' ?>>2 · Moyen</option>
                        <option value="3" <?= $sujet['difficulte'] == 3 ? 'selected' : '' ?>>3 · Difficile</option>
                    </select>
                </div>

            </div>

            <div>
                <label for="formateur_id">Proposé par</label>

                <select id="formateur_id" name="formateur_id">

                    <?php foreach ($formateurs as $formateur): ?>
                        <option
                            value="<?= $formateur['id'] ?>"
                            <?= $sujet['formateur_id'] == $formateur['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label for="description">Description <span class="hint">(facultatif)</span></label>

                <textarea id="description" name="description"><?= htmlspecialchars($sujet['description'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Enregistrer les modifications</button>
                <a class="btn btn-light" href="index.php">Annuler</a>
            </div>

        </form>

    </section>

</main>

<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>

</body>
</html>
