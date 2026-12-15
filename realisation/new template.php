<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rosé – Abayas</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Rosé.</a>

            <div class="menu">
                <a href="index.php#accueil">Accueil</a>
                <a href="index.php#collection">Collection</a>
                <a href="index.php#apropos">À propos</a>
                <a href="index.php#contact">Contact</a>
            </div>

            <div class="icons"><span>⌕</span><span>♡</span><span>👜</span></div>
        </nav>
    </header>

    <?php if ($selected): ?>

        <!-- ========== PAGE PRODUIT ========== -->
        <a href="index.php#collection" class="back">← Retour à la collection</a>

        <section class="product-page">

            <div class="thumbs">
                <img src="<?= htmlspecialchars($selected['image']) ?>" alt="">
                <img src="<?= htmlspecialchars($selected['image']) ?>" alt="">
            </div>

            <div class="main-photo tape">
                <img src="<?= htmlspecialchars($selected['image']) ?>" alt="<?= htmlspecialchars($selected['name']) ?>">
            </div>

            <div class="detail">
                <h1><?= htmlspecialchars($selected['name']) ?> ♡</h1>
                <div class="price"><?= $selected['price'] ?> Dhs</div>
                <p class="desc"><?= htmlspecialchars($selected['description']) ?></p>

                <h4>Couleurs</h4>
                <span class="dots">
                    <?php foreach ($selected['colors'] as $color): ?>
                        <span class="dot" style="background: <?= $color ?>"></span>
                    <?php endforeach; ?>
                </span>

                <form method="get" action="index.php">
                    <input type="hidden" name="id" value="<?= $selected['id'] ?>">

                    <h4>Taille</h4>
                    <div class="sizes">
                        <?php foreach ($sizes as $s): ?>
                            <input type="radio" name="size" id="size-<?= $s ?>" value="<?= $s ?>" <?= $s == $size ? "checked" : "" ?>>
                            <label for="size-<?= $s ?>" class="size"><?= $s ?></label>
                        <?php endforeach; ?>
                    </div>

                    <h4>Quantité</h4>
                    <input type="number" name="qty" min="1" value="<?= $qty ?>" class="qty-input">

                    <button type="submit" class="btn block">Valider mon choix</button>
                </form>

                <p class="choice">
                    Ton choix : taille <strong><?= $size ?></strong>, quantité <strong><?= $qty ?></strong>
                </p>

                <a href="<?= $whatsappLink ?>" class="btn block" target="_blank">Commander sur WhatsApp</a>
            </div>

        </section>

    <?php else: ?>

        <!-- ========== ACCUEIL ========== -->
        <section class="hero section" id="accueil">

            <div class="polaroid tape">
                <img src="images/polaroid.jpg" alt="">
                <span class="legend">you look so pretty ♡</span>
            </div>

            <div class="note tape">
                <h1>Wear your<br><span class="hl">soft power</span></h1>
                <p>Abayas modestes, pensées avec douceur et faites pour toi.</p>
                <a href="#collection" class="btn">Découvrir la collection ♥</a>
            </div>

            <div class="hero-figure">
                <img src="images/hero.png" alt="Abaya rose">
            </div>

            <div class="badge">made<br>with<br>love ♡</div>

        </section>

        <div class="gingham"></div>

        <p class="section-label">NOUVELLE COLLECTION ♡</p>

        <section class="products">
            <?php foreach ($latest as $product): ?>
                <a href="index.php?id=<?= $product['id'] ?>" class="card tape">
                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="info">
                        <div>
                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                            <span><?= $product['price'] ?> Dhs</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </section>

        <!-- ========== COLLECTION ========== -->
        <section class="section" id="collection">

            <h2 class="marker-title">Collection ♡</h2>

            <div class="filters">
                <?php foreach ($filters as $f): ?>
                    <a href="index.php?filter=<?= urlencode($f) ?>#collection" class="<?= $f == $filter ? 'active' : '' ?>">
                        <?= $f ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="products">
                <?php foreach ($filtered as $product): ?>
                    <a href="index.php?id=<?= $product['id'] ?>" class="card tape">
                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="info">
                            <div>
                                <strong><?= htmlspecialchars($product['name']) ?></strong>
                                <span><?= $product['price'] ?> Dhs</span>
                            </div>
                            <span class="dots">
                                <?php foreach ($product['colors'] as $color): ?>
                                    <span class="dot" style="background: <?= $color ?>"></span>
                                <?php endforeach; ?>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <p class="note-line">♡ you glow different when you're happy ♡</p>

        </section>

        <!-- ========== À PROPOS ========== -->
        <section class="section" id="apropos">

            <h2 class="marker-title">À propos ♡</h2>

            <div class="about">
                <div>
                    <h3>Notre histoire</h3>
                    <p>Rosé est né d'un amour pour la mode modeste et les petits détails qui rendent chaque tenue unique. Chaque abaya est pensée avec douceur, inspirée par la féminité, la simplicité et l'élégance du quotidien.</p>

                    <h3>Notre promesse</h3>
                    <ul class="promise">
                        <?php foreach ($promises as $item): ?>
                            <li><?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="polaroid tape">
                    <img src="images/sketch.jpg" alt="">
                    <span class="legend">from sketch to something you'll love ♡</span>
                </div>
            </div>

        </section>

        <!-- ========== CONTACT ========== -->
        <section class="section" id="contact">

            <h2 class="marker-title">Contact</h2>

            <div class="contact">
                <div class="contact-card tape">
                    <div class="row"><span>💬</span><div>WhatsApp<small>06 12 34 56 78</small></div></div>
                    <div class="row"><span>📷</span><div>Instagram<small>@rose.abayas</small></div></div>
                    <div class="row"><span>✉️</span><div>Email<small>hello@roseabayas.com</small></div></div>
                    <div class="row"><span>🚚</span><div>Livraison partout au Maroc</div></div>
                </div>

                <div class="faq">
                    <h3>FAQ</h3>
                    <?php foreach ($faq as $question => $answer): ?>
                        <details>
                            <summary><?= htmlspecialchars($question) ?></summary>
                            <p><?= htmlspecialchars($answer) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>

        </section>

    <?php endif; ?>

    <footer>
        thank you so much ♡
        <small>© 2026 Rosé. Livraison partout au Maroc.</small>
    </footer>

</body>
</html>
