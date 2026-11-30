<?php
require_once '../includes/auth.php';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    // Recherche : titre OU auteur ou categorie contient le mot
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ? OR categorie LIKE ? ORDER BY id_livre DESC");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM livres ORDER BY id_livre DESC");
}
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_active = 'livres';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - Bibliothèque GASA</title>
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
                <h1>Livres</h1>
                <p><?= count($livres) ?> livre(s) <?= $q !== '' ? 'pour « ' . htmlspecialchars($q) . ' »' : 'au catalogue' ?>.</p>
            </div>
            <div class="page-actions">
                <a href="ajouter_livre.php" class="btn btn-primary">
                    <span class="material-symbols-outlined">add</span> Ajouter un livre
                </a>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
        <?php endif; ?>

        <div class="panel">
            <div class="panel-head">
                <h2>Tous les livres</h2>
                <?php if ($q !== ''): ?>
                    <a href="livres.php" class="link">Effacer la recherche</a>
                <?php endif; ?>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Couverture</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Catégorie</th>
                        <th>Année</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($livres) > 0): ?>
                        <?php foreach ($livres as $livre): ?>
                            <tr>
                                <td>
                                    <span class="thumb">
                                        <img src="../assets/images/<?= htmlspecialchars($livre['couverture']) ?>" alt=""
                                             onerror="this.style.visibility='hidden'">
                                    </span>
                                </td>
                                <td><strong><?= htmlspecialchars($livre['titre']) ?></strong></td>
                                <td><?= htmlspecialchars($livre['auteur']) ?></td>
                                <td><span class="badge jaune"><?= htmlspecialchars($livre['categorie']) ?></span></td>
                                <td><?= htmlspecialchars($livre['annee']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="empty">Aucun livre trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>