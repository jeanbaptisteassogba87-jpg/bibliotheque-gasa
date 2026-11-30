<?php
require_once '../includes/auth.php';

$erreurs = [];
$valeurs = ['titre' => '', 'auteur' => '', 'categorie' => '', 'annee' => '', 'couverture' => '', 'summary' => ''];

// Catégories déjà utilisées (pour les suggestions du champ catégorie)
$categories = $pdo->query("SELECT DISTINCT categorie FROM livres ORDER BY categorie")->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // On récupère chaque champ du formulaire
    foreach ($valeurs as $champ => $v) {
        $valeurs[$champ] = trim($_POST[$champ] ?? '');
    }

    // ----- Validation -----
    if ($valeurs['titre'] === '' || mb_strlen($valeurs['titre']) > 120) {
        $erreurs[] = "Le titre est obligatoire (120 caractères maximum).";
    }
    if ($valeurs['auteur'] === '' || mb_strlen($valeurs['auteur']) > 50) {
        $erreurs[] = "L'auteur est obligatoire (50 caractères maximum).";
    }
    if ($valeurs['categorie'] === '' || mb_strlen($valeurs['categorie']) > 30) {
        $erreurs[] = "La catégorie est obligatoire (30 caractères maximum).";
    }
    $annee_max = (int) date('Y');
    if (!ctype_digit($valeurs['annee']) || (int) $valeurs['annee'] < 1000 || (int) $valeurs['annee'] > $annee_max) {
        $erreurs[] = "L'année doit être comprise entre 1000 et $annee_max.";
    }
    if ($valeurs['summary'] === '' || mb_strlen($valeurs['summary']) > 255) {
        $erreurs[] = "Le résumé est obligatoire (255 caractères maximum).";
    }
    // On accepte seulement un nom de fichier simple, pas un chemin comme ../../
    if ($valeurs['couverture'] !== '' && !preg_match('/^[\w\-]+\.(jpg|jpeg|png|webp)$/i', $valeurs['couverture'])) {
        $erreurs[] = "Nom de couverture invalide (exemple : mon_livre.jpg).";
    }

    // ----- Insertion si tout est correct -----
    if (empty($erreurs)) {
        $couverture = $valeurs['couverture'] !== '' ? $valeurs['couverture'] : 'default.jpg';

        $stmt = $pdo->prepare(
            "INSERT INTO livres (titre, auteur, categorie, annee, couverture, summary)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $valeurs['titre'], $valeurs['auteur'], $valeurs['categorie'],
            (int) $valeurs['annee'], $couverture, $valeurs['summary']
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Livre « " . $valeurs['titre'] . " » ajouté avec succès."];
        header("Location: livres.php");
        exit;
    }
}

$page_active = 'livres';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre - Bibliothèque GASA</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body class="admin-body">

    <?php include '../includes/sidebar.php'; ?>

    <main class="main">
        <?php include '../includes/topbar.php'; ?>

        <div class="page-head">
            <div>
                <h1>Ajouter un livre</h1>
                <p>Renseignez les informations du nouvel ouvrage.</p>
            </div>
            <div class="page-actions">
                <a href="livres.php" class="btn btn-secondary">
                    <span class="material-symbols-outlined">arrow_back</span> Retour à la liste
                </a>
            </div>
        </div>

        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-error">
                <?php foreach ($erreurs as $erreur): ?>
                    <div><?= htmlspecialchars($erreur) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="panel form-panel">
            <form method="POST" action="">
                <div class="form-grid">

                    <div class="form-group full">
                        <label for="titre">Titre *</label>
                        <input type="text" id="titre" name="titre" maxlength="120" required
                               value="<?= htmlspecialchars($valeurs['titre']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="auteur">Auteur *</label>
                        <input type="text" id="auteur" name="auteur" maxlength="50" required
                               value="<?= htmlspecialchars($valeurs['auteur']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="categorie">Catégorie *</label>
                        <input type="text" id="categorie" name="categorie" maxlength="30" list="liste-categories" required
                               value="<?= htmlspecialchars($valeurs['categorie']) ?>">
                        <datalist id="liste-categories">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label for="annee">Année de publication *</label>
                        <input type="number" id="annee" name="annee" min="1000" max="<?= date('Y') ?>" required
                               value="<?= htmlspecialchars($valeurs['annee']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="couverture">Fichier de couverture</label>
                        <input type="text" id="couverture" name="couverture" placeholder="ex : mon_livre.jpg"
                               value="<?= htmlspecialchars($valeurs['couverture']) ?>">
                        <small class="hint">Image à placer dans assets/images/. L'upload viendra plus tard.</small>
                    </div>

                    <div class="form-group full">
                        <label for="summary">Résumé * (255 caractères maximum)</label>
                        <textarea id="summary" name="summary" rows="4" maxlength="255" required><?= htmlspecialchars($valeurs['summary']) ?></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="livres.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-outlined">save</span> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>