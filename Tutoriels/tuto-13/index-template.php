
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
</head>
<body>

    <h1>Bienvenue sur mon Blog</h1>

    <h2>Articles trouvés : <?= count($articles) ?></h2>

    <?php foreach ($articles as $article): ?>
        <h3><?= htmlspecialchars($article['titre']) ?></h3>
    <?php endforeach; ?>

    <h2>Catégories trouvées : <?= count($categories) ?></h2>

    <?php foreach ($categories as $categorie): ?>
        <p><?= htmlspecialchars($categorie['libelle']) ?></p>
    <?php endforeach; ?>

</body>
</html>
  
      