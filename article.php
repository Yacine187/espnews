<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare("
    SELECT a.*, c.libelle AS categorie_nom, c.id AS categorie_id
    FROM Article a
    JOIN Categorie c ON a.categorie = c.id
    WHERE a.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$article) {
    $conn->close();
    header('Location: index.php');
    exit;
}

// Articles similaires (même catégorie, sauf celui-ci)
$stmt2 = $conn->prepare("
    SELECT id, titre, categorie
    FROM Article
    WHERE categorie = ? AND id != ?
    ORDER BY dateCreation DESC
    LIMIT 3
");
$stmt2->bind_param("ii", $article['categorie_id'], $id);
$stmt2->execute();
$similaires = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();
$conn->close();

$icons = ['Sport' => '⚽', 'Santé' => '🏥', 'Education' => '📚', 'Politique' => '🏛️'];
$icon = $icons[$article['categorie_nom']] ?? '📰';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titre']) ?> – M1GLSInews</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        .similaires { margin-top: 3rem; }
        .similaires h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--accent);
            display: inline-block;
        }
        .similaires-list { display: flex; flex-direction: column; gap: 0.75rem; }
        .similaire-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            text-decoration: none;
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            transition: border-color 0.15s;
        }
        .similaire-link:hover { border-color: var(--accent); }
        .similaire-link span { font-size: 1.2rem; flex-shrink: 0; }
    </style>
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
    <nav class="cat-nav" aria-label="Navigation catégories">
        <div class="cat-nav-inner">
            <a href="index.php">Toutes</a>
            <?php foreach (getCategories() as $cat): ?>
                <a href="index.php?categorie=<?= $cat['id'] ?>"
                   class="<?= $article['categorie_id'] === (int)$cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<!-- ARTICLE -->
<main class="main-container">
    <div class="article-detail">

        <a href="index.php?categorie=<?= $article['categorie_id'] ?>" class="back-link">
            ← <?= htmlspecialchars($article['categorie_nom']) ?>
        </a>

        <div class="article-hero">
            <span class="hero-icon"><?= $icon ?></span>
        </div>

        <span class="article-cat-tag"><?= htmlspecialchars($article['categorie_nom']) ?></span>

        <h1 class="article-title"><?= htmlspecialchars($article['titre']) ?></h1>

        <div class="article-meta">
            <span>✍️ M1GLSInews</span>
            <span>📅 Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></span>
            <?php if ($article['dateModification'] !== $article['dateCreation']): ?>
                <span>✏️ Modifié le <?= date('d/m/Y', strtotime($article['dateModification'])) ?></span>
            <?php endif; ?>
        </div>

        <div class="article-content">
            <?php
            $paragraphes = explode("\n", trim($article['contenu']));
            foreach ($paragraphes as $para):
                if (trim($para)):
            ?>
                <p><?= htmlspecialchars(trim($para)) ?></p>
            <?php
                endif;
            endforeach;
            ?>
        </div>

        <?php if (!empty($similaires)): ?>
        <div class="similaires">
            <h3>Sur le même sujet</h3>
            <div class="similaires-list">
                <?php foreach ($similaires as $s): ?>
                    <a href="article.php?id=<?= $s['id'] ?>" class="similaire-link">
                        <span><?= $icon ?></span>
                        <?= htmlspecialchars($s['titre']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<!-- FOOTER -->
<footer class="site-footer">
    <p><strong>M1GLSInews</strong> — M1GLSI, École Supérieure Polytechnique</p>
    <p style="margin-top:4px;">Département Génie Informatique · MGLSI</p>
</footer>

</body>
</html>
