
<?php

// 1. Fonction getBooks

function getBooks() {

    $file = "data/livres.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    $books = json_decode($content, true);

    return $books;
}


// 2. Fonction countBooks

function countBooks() {

    $books = getBooks();

    return count($books);
}


// 3. Fonction availableBooks

function availableBooks() {

    $books = getBooks();

    $available = [];

    foreach ($books as $book) {

        if ($book["disponible"] == true) {

            $available[] = $book;

        }

    }

    return $available;
}


// 4. Fonction booksWithDateFilter

function booksWithDateFilter($year) {

    $books = getBooks();

    $result = [];

    foreach ($books as $book) {

        if ($book["annee"] > $year) {

            $result[] = $book;

        }

    }

    return $result;
}


// 5. Fonction booksWithCategoryFilter

function booksWithCategoryFilter($category) {

    $books = getBooks();

    $total = 0;

    foreach ($books as $book) {

        if ($book["categorie"] == $category) {

            $total++;

        }

    }

    return $total;
}


// 6. Tester les fonctions

echo "Nombre total de livres : " . countBooks();

echo "<br>";

echo "Nombre de livres disponibles : " . count(availableBooks());

echo "<br>";

echo "Livres publiés après 2010 : " . count(booksWithDateFilter(2010));

echo "<br>";

echo "Livres Science-fiction : " . booksWithCategoryFilter("Science-fiction");

?>
