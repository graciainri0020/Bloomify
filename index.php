<?php
$pageTitle = 'Home';

require 'includes/header.php';
require_once 'includes/product_image.php';
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- HERO TEXT -->
            <div class="col-lg-6 hero-copy">

                <div class="eyebrow mb-3">
                    A little something, beautifully made
                </div>

                <h1>
                    Flowers That Speak<br>
                    From The Heart
                </h1>

                <p class="my-4">
                    Discover beautiful bouquets made to celebrate
                    every special moment. Find the perfect flowers
                    for someone you love.
                </p>

                <a class="btn btn-bloom me-2" href="shop.php">
                    Shop Now
                </a>

                <a class="btn btn-outline-bloom" href="custom.php">
                    Create Your Bouquet
                </a>

            </div>

            <!-- HERO IMAGE -->
            <div class="col-lg-6">

                <div class="hero-photo-frame">

                    <img
                        class="hero-img"
                        src="assets/images/hero-bloomify.jpg"
                        alt="Bloomify floral bouquet"
                    >

                </div>

            </div>

        </div>
    </div>
</section>


<!-- ================= SHOP BY OCCASION ================= -->
<section class="section">
    <div class="container">

        <div class="section-heading">
            <div class="eyebrow">Find your flowers</div>
            <h2>Shop by Occasion</h2>
        </div>

        <div class="row g-3">

            <?php
            foreach ([
                ['Rose Bouquet', 'pink-serenity.jpg'],
                ['Graduation Bouquet', 'graduation-bloom.jpg'],
                ['Birthday Bouquet', 'birthday-blush.jpg'],
                ['Money Bouquet', 'luxury-money.jpg'],
                ['Snack Bouquet', 'sweet-treat.jpg'],
                ['Premium Bouquet', 'white-elegance.jpg']
            ] as $cat):
            ?>

                <div class="col-6 col-lg-2">

                    <a
                        class="category-card d-block"
                        href="shop.php?category=<?= urlencode($cat[0]) ?>"
                    >

                        <img
                            src="<?= e(product_image($cat[1])) ?>"
                            alt="<?= e($cat[0]) ?>"
                        >

                        <div class="category-label">
                            <?= e($cat[0]) ?>
                        </div>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- ================= BEST SELLERS ================= -->
<section class="section pt-0">
    <div class="container">

        <div class="section-heading">

            <div class="eyebrow">Loved by many</div>

            <h2>Best Sellers</h2>

            <p>
                Our most-loved blooms, made to make someone smile.
            </p>

        </div>

        <div class="row g-4">

            <?php
            $q = $pdo->query("
                SELECT p.*, c.name category
                FROM products p
                JOIN categories c ON c.id = p.category_id
                ORDER BY p.id
                LIMIT 8
            ");

            while ($p = $q->fetch()):
                require 'includes/product_image.php';
            ?>

                <div class="col-6 col-lg-3">

                    <?php include 'includes/product_card.php'; ?>

                </div>

            <?php endwhile; ?>

        </div>

        <div class="text-center mt-4">

            <a class="btn btn-outline-bloom" href="shop.php">
                Explore all bouquets
            </a>

        </div>

    </div>
</section>


<!-- ================= PROMOTION ================= -->
<section class="section">
    <div class="container">

        <div class="promo row align-items-center">

            <div class="col-md-8">

                <div class="eyebrow">Made with love</div>

                <h2 class="section-title">
                    Make Every Moment Bloom
                </h2>

                <p>
                    Special flowers for your special someone.
                </p>

            </div>

            <div class="col-md-4 text-md-end">

                <a class="btn btn-bloom" href="shop.php">
                    Explore Collection
                </a>

            </div>

        </div>

    </div>
</section>


<!-- ================= WHY CHOOSE BLOOMIFY ================= -->
<section class="section">
    <div class="container">

        <div class="section-heading">
            <h2>Why Choose Bloomify</h2>
        </div>

        <div class="row text-center g-4">

            <?php
            foreach ([
                ['✿', 'Fresh & Beautiful Flowers'],
                ['♡', 'Personalized Bouquet'],
                ['🎀', 'Carefully Wrapped with Love'],
                ['✧', 'Easy Online Ordering']
            ] as $f):
            ?>

                <div class="col-6 col-lg-3">

                    <div class="feature-icon">
                        <?= $f[0] ?>
                    </div>

                    <h6 class="mt-3">
                        <?= $f[1] ?>
                    </h6>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- ================= TESTIMONIALS ================= -->
<section class="section">
    <div class="container">

        <div class="section-heading">

            <h2>Kind Words</h2>

            <p>
                Little notes from our Bloomify community
            </p>

        </div>

        <div class="row g-3">

            <?php
            foreach ([
                '“The bouquet was absolutely beautiful!”',
                '“Perfect graduation gift. Loved the packaging.”',
                '“The custom bouquet was exactly what I wanted.”'
            ] as $t):
            ?>

                <div class="col-md-4">

                    <div class="testimonial">

                        <?= $t ?>

                        <div class="mt-3 text-muted small">
                            — Bloomify customer (sample testimonial)
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<?php require 'includes/footer.php'; ?>