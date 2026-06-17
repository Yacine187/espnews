<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$categories = getCategories();
$conn = getConnection();

// Filtre catégorie
$catId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
$catName = '';

if ($catId > 0) {
    $stmt = $conn->prepare("SELECT libelle FROM Categorie WHERE id = ?");
    $stmt->bind_param("i", $catId);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $catName = $res ? $res['libelle'] : '';
    $stmt->close();

    $stmt = $conn->prepare("
        SELECT a.*, c.libelle AS categorie_nom
        FROM Article a
        JOIN Categorie c ON a.categorie = c.id
        WHERE a.categorie = ?
        ORDER BY a.dateCreation DESC
    ");
    $stmt->bind_param("i", $catId);
} else {
    $stmt = $conn->prepare("
        SELECT a.*, c.libelle AS categorie_nom
        FROM Article a
        JOIN Categorie c ON a.categorie = c.id
        ORDER BY a.dateCreation DESC
    ");
}
$stmt->execute();
$articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Icônes par catégorie
$icons = ['Sport' => '⚽', 'Santé' => '🏥', 'Education' => '📚', 'Politique' => '🏛️'];

$today = setlocale(LC_TIME, 'fr_FR.UTF-8', 'fr_FR') !== false
    ? strftime('%A %d %B %Y')
    : date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M1GLSInews – L'actualité du M1GLSI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <div class="header-top">
        <a href="index.php" class="logo">
            <div>
                <span class="logo-esp">M1GLSI</span><span class="logo-news">news</span>
                <span class="logo-tagline">École Supérieure Polytechnique – UCAD</span>
            </div>
        </a>
        <div class="header-date">
            <?= date('d/m/Y') ?><br>
            <span style="font-size:10px;letter-spacing:0.8px;text-transform:uppercase;">Dakar, Sénégal</span>
        </div>
    </div>
    <nav class="cat-nav" aria-label="Filtrer par catégorie">
        <div class="cat-nav-inner">
            <a href="index.php" class="<?= $catId === 0 ? 'active' : '' ?>">Toutes</a>
            <?php foreach ($categories as $cat): ?>
                <a href="?categorie=<?= $cat['id'] ?>"
                   class="<?= $catId === (int)$cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<!-- CONTENU PRINCIPAL -->
<main class="main-container">
    <h1 class="page-title">
        <?php if ($catName): ?>
            <?= htmlspecialchars($catName) ?>
            <span class="cat-pill"><?= count($articles) ?> article<?= count($articles) > 1 ? 's' : '' ?></span>
        <?php else: ?>
            À la une
        <?php endif; ?>
    </h1>

    <?php if (empty($articles)): ?>
        <div class="empty-state">
            <p style="font-size:2rem;margin-bottom:0.5rem;">📰</p>
            <p style="font-size:1.1rem;font-weight:500;color:#1A1A1A;">Aucun article dans cette catégorie</p>
            <p style="margin-top:0.5rem;"><a href="index.php" style="color:var(--accent);">← Voir tous les articles</a></p>
        </div>
    <?php else: ?>
        <div class="articles-grid">
            <?php foreach ($articles as $article):
                $icon = $icons[$article['categorie_nom']] ?? '📰';
                $excerpt = mb_substr(strip_tags($article['contenu']), 0, 160) . '…';
            ?>
                <a href="article.php?id=<?= $article['id'] ?>" class="article-card" aria-label="Lire : <?= htmlspecialchars($article['titre']) ?>">
                    <div class="card-img-wrap">
                        <span class="card-img-icon"><?= $icon ?></span>
                    </div>
                    <div class="card-body">
                        <span class="card-cat"><?= htmlspecialchars($article['categorie_nom']) ?></span>
                        <h2 class="card-title"><?= htmlspecialchars($article['titre']) ?></h2>
                        <p class="card-excerpt"><?= htmlspecialchars($excerpt) ?></p>
                        <div class="card-meta">
                            <span>M1GLSInews</span>
                            <span class="dot">●</span>
                            <span>Il y a <?= timeAgo($article['dateCreation']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- FOOTER -->
<footer class="site-footer">
    <p><strong>M1GLSInews</strong> — M1GLSI, École Supérieure Polytechnique</p>
    <p style="margin-top:4px;">Département Génie Informatique · MGLSI</p>
</footer>

</body>
</html>
