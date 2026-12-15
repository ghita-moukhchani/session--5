<?php
require_once "functions.php";

// ---------- Les produits (depuis data/produits.json) ----------
$products = getProducts();

$promises = ["Des matières de qualité", "Des coupes confortables", "Des designs exclusifs", "Fait avec amour"];

$faq = [
    "Quels sont les délais de livraison ?" => "La livraison prend généralement 2 à 4 jours partout au Maroc.",
    "Puis-je échanger un article ?" => "Oui, l'échange est possible sous 7 jours si l'article n'est pas porté.",
    "Comment choisir ma taille ?" => "Consulte le guide des tailles sur la page du produit, ou écris-nous sur WhatsApp.",
    "Vos abayas sont-elles opaques ?" => "Oui, nos tissus sont choisis pour être opaques et confortables."
];

$whatsapp = "212612345678"; // à remplacer par ton vrai numéro

// ---------- Filtre de la collection (?filter=Special) ----------
$filters = ["Tous", "Everyday", "Special", "Nouveautés"];
$filter = $_GET['filter'] ?? "Tous";
if (!in_array($filter, $filters)) {
    $filter = "Tous";
}

$filtered = filterProducts($products, $filter);

// ---------- Nouvelle collection (4 produits max) ----------
$latest = latestProducts($products, 4);

// ---------- Page produit (?id=1) ----------
$selected = null;
if (isset($_GET['id'])) {
    $selected = getProductById($products, $_GET['id']);
}

$sizes = ["S", "M", "L", "XL"];
$size = $_GET['size'] ?? "M";
if (!in_array($size, $sizes)) {
    $size = "M";
}
$qty = max(1, (int)($_GET['qty'] ?? 1));

if ($selected) {
    $whatsappLink = whatsappLink($whatsapp, $selected, $size, $qty);
}

require_once "new template.php";
?>
