<?php
require_once __DIR__ . '/includes/db.php';

// The featured items needed for the homepage carousel
$statement = $pdo->query(
    'SELECT name, image_url FROM Products WHERE featured = 1 ORDER BY id'
);
$featuredProducts = $statement->fetchAll();

$pageTitle = 'SleekKeebs | Find your typing happy place';
$currentPage = 'home';
// Importing the header
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <?php
    // Featured slides contain only product names and images from the database.
    $slides = $featuredProducts ?: [[
        'name' => 'SleekKeebs Featured Keyboards',
        'image_url' => 'images/keyboard-hero.png',
    ]];
    ?>
    <!-- Carousel of featured products -->
    <div class="carousel-heading page-width">
        <h2 id="featured-title">SleekKeebs Featured Keyboards</h2>
    </div>
    <section class="hero-carousel" aria-labelledby="featured-title" aria-roledescription="carousel" data-carousel>
        <div class="carousel-slides" id="hero-slides" aria-live="polite">
            <!-- Using a foreach loop to iterate through the slides and display each one -->
            <?php foreach ($slides as $index => $product): ?>
                <?php
                // Some validation to make sure the path only goes to the images folder
                // More for security, but good practice to prevent any potential issues with the image paths.
                $imagePath = (string) $product['image_url'];
                if (!preg_match('~^images/[a-zA-Z0-9_./ -]+$~D', $imagePath)
                    || str_contains($imagePath, '..')) {
                    $imagePath = 'images/product-placeholder.svg';
                }
                ?>
                <article class="hero-slide" data-slide
                         aria-roledescription="slide"
                         aria-label="<?= $index + 1 ?> of <?= count($slides) ?>"
                         <?= $index === 0 ? '' : 'hidden' ?>>
                    <img class="slide-image" src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                         width="600" height="450"
                         <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                    <div class="slide-caption page-width">
                        <h2><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <!-- Carousel controls are only displayed if there is more than one slide -->
        <?php if (count($slides) > 1): ?>
            <div class="carousel-controls page-width" data-carousel-controls hidden>
                <button class="carousel-arrow" type="button" data-rotation aria-label="Pause automatic cycling" aria-controls="hero-slides">&#10074;&#10074;</button>
                <button class="carousel-arrow" type="button" data-previous aria-label="Previous slide" aria-controls="hero-slides">&#8592;</button>
                <div class="carousel-dots" aria-label="Choose a slide">
                    <?php foreach ($slides as $index => $product): ?>
                        <button class="carousel-dot" type="button" data-go-to="<?= $index ?>"
                                aria-label="Show slide <?= $index + 1 ?>: <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                aria-controls="hero-slides"></button>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-arrow" type="button" data-next aria-label="Next slide" aria-controls="hero-slides">&#8594;</button>
            </div>
        <?php endif; ?>
    </section>

    <section class="store-intro page-width" aria-labelledby="home-title">
        <div>
            <h1 id="home-title">Add that perfect touch to your setup</h1>
        </div>
        <div>
            <p>Custom keyboards personalized for you. Explore the collection and find your next favorite way to type.</p>
            <a class="button" href="products.php">Explore the collection <span aria-hidden="true">&#8599;</span></a>
        </div>
    </section>
</main>
<!-- Importing the footer -->
<?php require __DIR__ . '/includes/footer.php'; ?>
