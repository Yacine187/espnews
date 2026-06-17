<?php
/**
 * VUE: Détail d'un article
 * Données disponibles: $article, $similaires, $categories, $pageTitle
 */

if (!$article) {
    header('Location: index.php');
    exit;
}

// Icônes par catégorie
$icons = [
    'Sport' => '⚽',
    'Santé' => '🏥',
    'Education' => '📚',
    'Politique' => '🏛️'
];

$icon = $icons[$article->getCategorieNom()] ?? '📰';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article->getTitre()) ?> – M1GLSInews</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(dirname(__DIR__, 3)) ?>/css/style.css">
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
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?categorie=<?= $cat->getId() ?>"
                   class="<?= $article->getCategorieId() === $cat->getId() ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat->getLibelle()) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</header>

<!-- ARTICLE -->
<main class="main-container">
    <div class="article-detail">

        <a href="index.php?categorie=<?= $article->getCategorieId() ?>" class="back-link">
            ← <?= htmlspecialchars($article->getCategorieNom()) ?>
        </a>

        <div class="article-hero">
            <span class="hero-icon"><?= $icon ?></span>
        </div>

        <span class="article-cat-tag"><?= htmlspecialchars($article->getCategorieNom()) ?></span>

        <h1 class="article-title"><?= htmlspecialchars($article->getTitre()) ?></h1>

        <div class="article-meta">
            <span>✍️ M1GLSInews</span>
            <span>📅 Publié le <?= $article->getDateCreation()->format('d/m/Y à H:i') ?></span>
            <?php if ($article->getDateModification()->format('Y-m-d') !== $article->getDateCreation()->format('Y-m-d')): ?>
                <span>✏️ Modifié le <?= $article->getDateModification()->format('d/m/Y') ?></span>
            <?php endif; ?>
        </div>

        <div class="article-content">
            <?php
            $paragraphes = explode("\n", trim($article->getContenu()));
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
                    <a href="index.php?url=article&id=<?= $s->getId() ?>" class="similaire-link">
                        <span><?= $icon ?></span>
                        <?= htmlspecialchars($s->getTitre()) ?>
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