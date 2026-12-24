<?php

require __DIR__ . '/../config/database.php';

$formateurs = $pdo->query("SELECT * FROM formateurs")->fetchAll();

$errors = [];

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

        $sql = "INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titre, $categorie, $difficulte, $description, $formateur_id]);

        header("Location: index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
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
            <h1>Ajouter un sujet</h1>
            <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
        </div>

        <a class="btn btn-light" href="index.php">← Retour à la liste</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <form class="form" method="post">

            <div>
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre" placeholder="Ex. Docker pour les débutants">
            </div>

            <div class="form-row">

                <div>
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie">
                        <option value=""> Choisir </option>
                        <option value="front">Frontend</option>
                        <option value="back">Backend</option>
                        <option value="bdd">Base de données</option>
                        <option value="outils">Outils</option>
                        <option value="soft_skills">Soft skills</option>
                    </select>
                </div>

                <div>
                    <label for="difficulte">Difficulté</label>
                    <select id="difficulte" name="difficulte">
                        <option value=""> Choisir </option>
                        <option value="1">1 Facile</option>
                        <option value="2">2 Moyen</option>
                        <option value="3">3 Difficile</option>
                    </select>
                </div>

            </div>

            <div>
                <label for="formateur_id">Proposé par</label>

                <select id="formateur_id" name="formateur_id">
                    <option value=""> Choisir un formateur </option>

                    <?php foreach ($formateurs as $formateur): ?>
                        <option value="<?= $formateur['id'] ?>">
                            <?= htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label for="description">
                    Description <span class="hint">(facultatif)</span>
                </label>
                <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Enregistrer</button>
                <a class="btn btn-light" href="index.php">Annuler</a>
            </div>

        </form>

    </section>

</main>

<footer class="footer">
    VeilleHub · gestion des veilles de la classe
</footer>

</body>
</html>
