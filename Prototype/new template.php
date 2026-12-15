<!DOCTYPE html>
<html lang="fr">
       
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio</title>
    <link rel="stylesheet" href="index.css">
</head>
   
<body>

    <header>
        <nav class="navbar">
            <h2>⨳Soli⨳<span>Ways</span></h2>

            <div class="menu">
                <a href="#">Accueil</a>
                <a href="#projects">Projects</a>
                <a href="#">À propos</a>
                <a href="#">Contact</a>
            </div>
        </nav>
    </header>

    <section class="hero">
    
        <div class="hero-content">
            <h1>Mon <span>Portfolio</span></h1>
            <p>Je suis développeuse web débutante.</p>
        
            <a href="#projects" class="hero-button">
                Découvrir mes projets
            </a>
        </div>

        <div class="project-stats">

            <div class="stat">
                <h3><?= $completed ?></h3>
                <p>Projets terminés</p>
            </div>

            <div class="stat">
                <h3><?= $ongoing ?></h3>
                <p>Projets en cours</p>
            </div>

        </div>

    </section>

    <section class="projets-section" id="projects">

        <h2>Mes <span>Projets</span></h2>

        <p class="section-description">
            Découvrez les projets que j'ai réalisés.
        </p>

        <div class="projects-container">

            <?php foreach ($projects as $project): ?>

                <div class="project-card">
                    

                    <img
                        src="<?= htmlspecialchars($project['image']) ?>"
                        alt="<?= htmlspecialchars($project['title']) ?>"
                    >

                    <div class="card-content">

                        <div class="card-header">

                            <h3>
                                <?= htmlspecialchars($project['title']) ?>
                            </h3>

                            <?php if ($project['status'] == "Terminé"): ?>

                                <span class="status completed">
                                    Terminé
                                </span>

                            <?php else: ?>

                                <span class="status progress">
                                    En cours
                                </span>

                            <?php endif; ?>

                        </div>

                        <p class="description">
                            <?= htmlspecialchars($project['description']) ?>
                        </p>

                        <p class="category">
                            Catégorie:
                            <?= htmlspecialchars($project['category']) ?>
                        </p>

                        <div class="technologies">

                            <?php foreach ($project['technologies'] as $technology): ?>

                                <span class="technology">
                                    <?= htmlspecialchars($technology) ?>
                                </span>

                            <?php endforeach; ?>

                        </div>

                        <a href="#" class="project-button">
                            Voir plus →
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <footer>
        <p>© 2026 Ghita. All rights reserved.</p>
    </footer>

</body>
</html>




