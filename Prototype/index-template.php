<?php
require_once "index.php";   // باش نستعملو الفونكسيونات

$books = getBooks();
$recentBooks = booksWithDateFilter($books, 2011);   // بعد 2010
$availableCount = count(availableBooks($books));

// لائحة الفئات بلا تكرار
$categories = array_unique(array_column($books, 'categorie'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <section class="hero">
        <div class="hero-content">
            <h1>Ma <span>bibliothèque</span></h1>
            <p>Liste des livres publiés après 2010</p>
        </div>

        <div class="project-stats">
            <div class="stat">
                <h3><?= $availableCount ?></h3>
                <p>Livres disponibles</p>
            </div>

            <?php foreach ($categories as $category): ?>
                <div class="stat">
                    <h3><?= booksWithCategoryFilter($books, $category) ?></h3>
                    <p><?= htmlspecialchars($category) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="projets-section">
        <div class="projects-container">

            <?php foreach ($recentBooks as $book): ?>
                <div class="project-card">
                    <div class="card-content">

                        <div class="card-header">
                            <h3><?= htmlspecialchars($book['titre']) ?></h3>

                            <?php if ($book['disponible']): ?>
                                <span class="status completed">Disponible</span>
                            <?php else: ?>
                                <span class="status in-progress">Emprunté</span>
                            <?php endif; ?>
                        </div>

                        <p class="description">
                            <?= htmlspecialchars($book['auteur']) ?>
                            • <?= htmlspecialchars($book['categorie']) ?>
                        </p>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </section>

</body>
</html>
