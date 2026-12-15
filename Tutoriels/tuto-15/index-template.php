
<?php

require_once "index.php";

$books = booksWithDateFilter(2010);

$available = availableBooks();

$categories = [
    "Science-fiction",
    "Essai",
    "Fantastique",
    "Roman"
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ma bibliothèque</title>

</head>

<body>

    <header>

        <h1>Ma bibliothèque</h1>

        <p>
            Nombre total de livres :
            <?= countBooks() ?>
        </p>

        <p>
            Nombre de livres disponibles :
            <?= count($available) ?>
        </p>

        <h3>Nombre de livres par catégorie :</h3>

        <?php foreach ($categories as $category): ?>

            <p>
                <?= $category ?> :
                <?= booksWithCategoryFilter($category) ?>
            </p>

        <?php endforeach; ?>

    </header>


    <main>

        <h2>Liste des livres publiés après 2010</h2>

        <div class="books">

            <?php foreach ($books as $book): ?>

                <div class="card">

                    <h3>
                        <?= htmlspecialchars($book["titre"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($book["auteur"]) ?>
                        •
                        <?= htmlspecialchars($book["categorie"]) ?>
                    </p>

                    <p>
                        Année :
                        <?= $book["annee"] ?>
                    </p>

                    <?php if ($book["disponible"] == true): ?>

                        <p>Disponible</p>

                    <?php else: ?>

                        <p>Emprunté</p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </main>

</body>

</html>
