<?php

// 1) Lire le fichier JSON et le convertir en tableau
function getBooks() {
    $file = "data/livres.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $books = json_decode($content, true);

    return $books;
}

// 2) Nombre de livres
function countBooks($books) {
    return count($books);
}

// 3) Livres disponibles seulement
function availableBooks($books) {
    $result = [];

    foreach ($books as $book) {
        if ($book['disponible'] == true) {
            $result[] = $book;
        }
    }

    return $result;
}

// 4) Livres publiés à partir d'une année
function booksWithDateFilter($books, $year) {
    $result = [];

    foreach ($books as $book) {
        if ($book['annee'] >= $year) {
            $result[] = $book;
        }
    }

    return $result;
}

// 5) Nombre de livres d'une catégorie
function booksWithCategoryFilter($books, $category) {
    $count = 0;

    foreach ($books as $book) {
        if ($book['categorie'] == $category) {
            $count++;
        }
    }

    return $count;
}

// 6) Tests
$books = getBooks();

echo "Nombre de livres : " . countBooks($books) . "<br>";
echo "Livres disponibles : " . count(availableBooks($books)) . "<br>";
echo "Livres depuis 2011 : " . count(booksWithDateFilter($books, 2011)) . "<br>";
echo "Livres Essai : " . booksWithCategoryFilter($books, "Essai") . "<br>";
