<?php

// 1) Lire le fichier JSON et le convertir en tableau
function getProducts() {
    $file = "data/produits.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $products = json_decode($content, true);

    return $products;
}

// 2) Nombre de produits
function countProducts($products) {
    return count($products);
}

// 3) Filtrer par catégorie ("Tous" = tout, "Nouveautés" = produits new)
function filterProducts($products, $filter) {
    if ($filter == "Tous") {
        return $products;
    }

    $result = [];

    foreach ($products as $product) {
        if ($filter == "Nouveautés" && $product['new'] == true) {
            $result[] = $product;
        } elseif ($product['category'] == $filter) {
            $result[] = $product;
        }
    }

    return $result;
}

// 4) Les derniers produits "new" (limite = nombre maximum)
function latestProducts($products, $limit) {
    $result = [];

    foreach ($products as $product) {
        if ($product['new'] == true && count($result) < $limit) {
            $result[] = $product;
        }
    }

    return $result;
}

// 5) Chercher un produit par son id (retourne null si introuvable)
function getProductById($products, $id) {
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }

    return null;
}

// 6) Nombre de produits d'une catégorie
function countByCategory($products, $category) {
    $count = 0;

    foreach ($products as $product) {
        if ($product['category'] == $category) {
            $count++;
        }
    }

    return $count;
}

// 7) Lien WhatsApp avec le message déjà écrit
function whatsappLink($number, $product, $size, $qty) {
    $message = "Bonjour, je veux commander " . $product['name'] . " (taille " . $size . ") x" . $qty;

    return "https://wa.me/" . $number . "?text=" . urlencode($message);
}
