<?php

require __DIR__ . '/../config/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM apprenants WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$apprenant = $stmt->fetch();

if (!$apprenant) {
    die("Apprenant introuvable.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $classe = trim($_POST['classe']);

    if (empty($nom) || empty($prenom) || empty($email)) {
        $errors[] = "Tous les champs obligatoires doivent être remplis.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }

    $sql = "SELECT id FROM apprenants WHERE email = ? AND id != ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email, $id]);

    if ($stmt->fetch()) {
        $errors[] = "Cette adresse email existe déjà.";
    }

    if (empty($errors)) {

        $sql = "UPDATE apprenants
                SET nom = ?, prenom = ?, email = ?, classe = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $classe, $id]);

        header("Location: index.php");
        exit;
    }

    $apprenant = $_POST;
}

?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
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
            <h1>Modifier un apprenant</h1>
            <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
        </div>

        <a class="btn btn-light" href="index.php">← Retour à la liste</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="card">

        <form class="form" method="post">

            <div class="form-row">

                <div>
                    <label for="nom">Nom</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="<?= htmlspecialchars($apprenant['nom']) ?>"
                    >
                </div>

                <div>
                    <label for="prenom">Prénom</label>
                    <input
                        type="text"
                        id="prenom"
                        name="prenom"
                        value="<?= htmlspecialchars($apprenant['prenom']) ?>"
                    >
                </div>

            </div>

            <div>
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($apprenant['email']) ?>"
                >
            </div>

            <div>
                <label for="classe">Classe</label>
                <input
                    type="text"
                    id="classe"
                    name="classe"
                    value="<?= htmlspecialchars($apprenant['classe']) ?>"
                >
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Enregistrer les modifications</button>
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
