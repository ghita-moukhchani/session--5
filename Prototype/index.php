<?php
$projects = [
    [
        "id" => 1,
        "title" => "Site web E-commerce",
        "description" => "Une boutique en ligne permettant de consulter les produits et de passer des commandes.",
        "image" => "images/abaya.jpg",
        "technologies" => ["HTML", "CSS", "JavaScript", "PHP"],
        "category" => "Web",
        "status" => "Terminé"
    ],
    [
        "id" => 2,
        "title" => "Application de gestion scolaire",
        "description" => "Une application pour gérer les étudiants, les formateurs et les notes.",
        "image" => "images/Gestion scolaire.jpg",
        "technologies" => ["PHP", "MySQL", "Bootstrap"],
        "category" => "Web",
        "status" => "En cours"
    ],
    [
        "id" => 3,
        "title" => "Application météo",
        "description" => "Une application permettant de consulter les prévisions météorologiques.",
        "image" => "images/meteo.jpg",
        "technologies" => ["HTML", "CSS", "JavaScript", "API"],
        "category" => "JavaScript",
        "status" => "Terminé"
    ],
    [
        "id" => 4,
        "title" => "Gestionnaire des tâches",
        "description" => "Une application permettant de créer, organiser et suivre les tâches quotidiennes.",
        "image" => "images/Gestionnaire des tâches.jpg",
        "technologies" => ["Laravel", "MySQL", "Tailwind CSS"],
        "category" => "Web",
        "status" => "Terminé"
    ],
    [
        "id" => 5,
        "title" => "Application de réservation",
        "description" => "Une plateforme de réservation de chambres d'hôtel avec gestion des disponibilités.",
        "image" => "images/Application de réservation.jpg",
        "technologies" => ["PHP", "MySQL", "JavaScript"],
        "category" => "Web",
        "status" => "En cours"
    ],
    [
        "id" => 6,
        "title" => "Jeu Memory",
        "description" => "Un jeu de mémoire permettant de retrouver les paires de cartes identiques.",
        "image" => "images/Jeu Memory.jpg",
        "technologies" => ["HTML", "CSS", "JavaScript"],
        "category" => "JavaScript",
        "status" => "Terminé"
    ],
    [
        "id" => 7,
        "title" => "Application de gestion de stock",
        "description" => "Une application pour gérer les produits, les fournisseurs et les mouvements de stock.",
        "image" => "images/Gestion de stock.jpg",
        "technologies" => ["Java", "MySQL", "JavaFX"],
        "category" => "Desktop",
        "status" => "En cours"
    ],
    [
        "id" => 8,
        "title" => "Réseau social étudiant",
        "description" => "Une plateforme permettant aux étudiants de partager des publications et d'échanger des messages.",
        "image" => "images/Réseau social étudiant.jpg",
        "technologies" => ["React", "Node.js", "MongoDB"],
        "category" => "Web",
        "status" => "Terminé"
    ]
];
$completed = 0;
$ongoing = 0;

foreach ($projects as $project) {
    if ($project['status'] == "Terminé") {
        $completed++;
    } else {
        $ongoing++;
    }
}
require_once "new template.php";
?>