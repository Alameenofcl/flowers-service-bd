<?php
require_once 'includes/functions.php';
require_once 'config/db.php';
$seo_title    = 'Fresh Flowers Delivery in Dhaka';
$seo_desc     = 'Flower Service BD - Dhaka\'s trusted flower shop. Order fresh bouquets for birthdays, weddings, anniversaries & all occasions. Same day delivery available across Dhaka.';
$seo_keywords = 'flower delivery dhaka, fresh flowers bangladesh, birthday flowers, wedding bouquet, anniversary flowers, same day flower delivery dhaka';
require_once 'includes/header.php';
?>

<style>
/* ═══════════════════════════════════════
   HERO BANNER CAROUSEL — FULLY RESPONSIVE
   Desktop: full-width, fixed height, cover
   Mobile:  container padding + rounded corners,
            image scales naturally (no crop)
═══════════════════════════════════════ */

/* ── Desktop: full bleed banner ── */
.hero-banner-wrap {
    width: 100%;
    background: transparent;
}

#heroCarousel {
    width: 100%;
    overflow: hidden;
    border-radius: 0;
}

#heroCarousel .carousel-item {
    height: 460px;
    overflow: hidden;
}

#heroCarousel .carousel-item a {
    display: block;
    width: 100%;
    height: 100%;
}

#heroCarousel .carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    display: block;
}

/* ── Indicators ── */
#heroCarousel .carousel-indicators {
    bottom: 10px;
    margin-bottom: 0;
    z-index: 10;
}

#heroCarousel .carousel-indicators button {
    width: 8px !important;
    height: 8px !important;
    border-radius: 50% !important;
    border: 2px solid rgba(255,255,255,0.9) !important;
    background: transparent !important;
    padding: 0;
    margin: 0 3px;
    opacity: 1 !important;
    transition: all 0.3s;
}

#heroCarousel .carousel-indicators button.active {
    width: 22px !important;
    border-radius: 6px !important;
    background: #fff !important;
    border-color: #fff !important;
}

/* ── Arrows ── */
#heroCarousel .carousel-control-prev,
#heroCarousel .carousel-control-next {
    width: 36px !important;
    height: 36px !important;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.4);
    border-radius: 50%;
    opacity: 0 !important;
    transition: opacity 0.3s;
    bottom: auto;
    z-index: 10;
}

#heroCarousel:hover .carousel-control-prev,
#heroCarousel:hover .carousel-control-next {
    opacity: 1 !important;
}

@media (hover: none) {
    #heroCarousel .carousel-control-prev,
    #heroCarousel .carousel-control-next {
        opacity: 0.8 !important;
    }
}

/* ── Large desktop ── */
@media (min-width: 1400px) {
    #heroCarousel .carousel-item { height: 520px; }
}

/* ── Tablet ── */
@media (max-width: 991px) {
    #heroCarousel .carousel-item { height: 300px; }
}

/* ══════════════════════════════════════
   MOBILE — container + rounded + no crop
══════════════════════════════════════ */
@media (max-width: 767px) {
    .hero-banner-wrap {
        padding: 10px 14px;
    }

    #heroCarousel {
        border-radius: 14px;
        overflow: hidden;
    }

    /* Let image define its own height — no fixed height, no cropping */
    #heroCarousel .carousel-item {
        height: auto !important;
    }

    #heroCarousel .carousel-item a {
        height: auto;
    }

    #heroCarousel .carousel-item img {
        width: 100%;
        height: auto !important;
        object-fit: unset;
        display: block;
        border-radius: 14px;
    }

    #heroCarousel .carousel-indicators {
        bottom: 6px;
    }

    #heroCarousel .carousel-indicators button {
        width: 6px !important;
        height: 6px !important;
    }

    #heroCarousel .carousel-indicators button.active {
        width: 16px !important;
    }

    #heroCarousel .carousel-control-prev,
    #heroCarousel .carousel-control-next {
        width: 28px !important;
        height: 28px !important;
    }
}

/* ═══════════════════════════════════════
   REST OF PAGE STYLES
═══════════════════════════════════════ */

/* Featured Products Section */
.featured-section {
    background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
    padding: 40px 0;
}

/* Why Choose Us Section */
.features-section {
    padding: 36px 0;
    background: white;
}

.feature-card {
    padding: 40px 30px;
    border-radius: 20px;
    background: white;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
    border: 2px solid transparent;
}

.feature-card:hover {
    transform: translateY(-10px);
    border-color: #667eea;
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
}

.feature-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 35px;
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: rotateY(360deg);
}

.icon-green {
    background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
    color: #2d5016;
}

.icon-blue {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: #1e3a8a;
}

.icon-orange {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #7c2d12;
}

/* Testimonials Section */
.testimonials-section {
    padding: 36px 0;
    background: linear-gradient(135deg, #1a3a6b 0%, #0f2347 100%);
    color: white;
}

.testimonial-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 14px;
    padding: 18px 20px;
    height: 100%;
    transition: all 0.3s ease;
}

.testimonial-card:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-3px);
}

.quote-icon {
    font-size: 24px;
    opacity: 0.3;
    margin-bottom: 8px;
}

.testimonial-text {
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 12px;
    font-style: italic;
}

.customer-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.customer-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.3);
}

.customer-name {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 5px;
}

.customer-location {
    opacity: 0.8;
    font-size: 14px;
}

.stars {
    color: #fbbf24;
    margin-bottom: 15px;
}

/* CTA Section */
.cta-section {
    padding: 36px 0;
    background: linear-gradient(135deg, #ffb6c1 0%, #ffc0cb 100%);
    color: #7a1a3a;
    text-align: center;
}

.cta-section h2 {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 10px;
}

.cta-section p {
    font-size: 15px;
    margin-bottom: 20px;
    opacity: 0.95;
}

/* Responsive */
@media (max-width: 768px) {
    .featured-section { padding: 20px 0 !important; }
    .featured-section .text-center.mb-5 { margin-bottom: 1rem !important; }
    .section-title { font-size: 22px; }
}

@media (max-width: 576px) {
    .section-title { font-size: 18px; }
}
</style>

<?php
// Auto-create carousel_slides table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS `carousel_slides` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `image` varchar(255) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$slides = $pdo->query("SELECT * FROM carousel_slides ORDER BY id ASC")->fetchAll();
?>

<!-- Marquee Strip -->
<div style="background:#1a3a6b; overflow:hidden; padding:7px 0;">
    <div class="marquee-track">
        🚚 Order any Item Above Tk. 3000 and Get Free Delivery Anywhere in Dhaka &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        🌸 Order any Item Above Tk. 3000 and Get Free Delivery Anywhere in Dhaka &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        🚚 Order any Item Above Tk. 3000 and Get Free Delivery Anywhere in Dhaka &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </div>
</div>
<style>
.marquee-track {
    display: inline-block;
    white-space: nowrap;
    animation: marqueeRun 25s linear infinite;
    color: #90ee90;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.4px;
}
@keyframes marqueeRun {
    from { transform: translateX(100vw); }
    to   { transform: translateX(-200%); }
}
@media (max-width: 576px) {
    .marquee-track { font-size: 11px; }
}
</style>

<!-- Hero Carousel -->
<div class="hero-banner-wrap">
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-indicators">
        <?php foreach ($slides as $i => $s): ?>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active"' : '' ?>></button>
        <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
    <?php foreach ($slides as $i => $s): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
            <a href="shop.php">
                <img src="<?= htmlspecialchars($s['image']) ?>"
                     alt="Fresh Flower Bouquet Delivery in Dhaka - Flower Service BD Banner <?= $i+1 ?>"
                     <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
            </a>
        </div>
    <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
</div><!-- /.hero-banner-wrap -->

<script>
// Navigate to shop on tap/click — but not on swipe
(function() {
    var carousel = document.getElementById('heroCarousel');
    if (!carousel) return;
    var startX = 0, startY = 0;

    carousel.addEventListener('mousedown', function(e) { startX = e.clientX; startY = e.clientY; });
    carousel.addEventListener('touchstart', function(e) { startX = e.touches[0].clientX; startY = e.touches[0].clientY; }, {passive:true});

    carousel.addEventListener('click', function(e) {
        // Ignore clicks on prev/next buttons
        if (e.target.closest('.carousel-control-prev, .carousel-control-next, .carousel-indicators')) return;
        var dx = Math.abs(e.clientX - startX);
        var dy = Math.abs(e.clientY - startY);
        // Only navigate if it was a tap (not a swipe)
        if (dx < 10 && dy < 10) {
            window.location.href = 'shop.php';
        }
    });

    carousel.addEventListener('touchend', function(e) {
        if (e.target.closest('.carousel-control-prev, .carousel-control-next, .carousel-indicators')) return;
        var dx = Math.abs(e.changedTouches[0].clientX - startX);
        var dy = Math.abs(e.changedTouches[0].clientY - startY);
        if (dx < 10 && dy < 10) {
            window.location.href = 'shop.php';
        }
    });
})();
</script>

<!-- SEO Heading -->
<div style="background:#fff; padding:10px 0 0;">
    <div class="container">
        <h1 style="font-size:15px; font-weight:600; color:#888; margin:0; letter-spacing:0.2px; line-height:1.5;">
            Online Flower Shop in Dhaka — Fresh Flower Bouquet Delivery for Every Occasion
        </h1>
    </div>
</div>

<!-- Featured Products Section -->
<section class="featured-section" style="padding-top:30px;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title fw-bold">Featured Products</h2>
            <p class="text-muted">Handpicked fresh bouquets just for you</p>
        </div>

        <div class="row g-3">
            <?php
            // Get Floral Jewellery category ID
            $fj_cat = $pdo->query("SELECT id FROM categories WHERE name = 'Floral Jewellery' LIMIT 1")->fetchColumn();
            
            // Get 1 product from Floral Jewellery for position 2
            $fj_product = null;
            if ($fj_cat) {
                $fj_stmt = $pdo->prepare("SELECT p.*, pc.category_id FROM products p 
                    INNER JOIN product_categories pc ON p.id = pc.product_id 
                    WHERE pc.category_id = ? AND p.image IS NOT NULL AND p.image != '' 
                    ORDER BY p.id DESC LIMIT 1");
                $fj_stmt->execute([$fj_cat]);
                $fj_product = $fj_stmt->fetch();
            }

            // Get other latest products (excluding the FJ product if found)
            $exclude_id = $fj_product ? $fj_product['id'] : 0;
            $limit = $fj_product ? 7 : 8; // If we have FJ product, get 7 others; otherwise get 8
            $other_stmt = $pdo->prepare("SELECT p.*, pc.category_id FROM products p 
                INNER JOIN product_categories pc ON p.id = pc.product_id 
                WHERE p.id != ? AND p.image IS NOT NULL AND p.image != '' 
                GROUP BY p.id ORDER BY p.id DESC LIMIT ?");
            $other_stmt->execute([$exclude_id, $limit]);
            $other_products = $other_stmt->fetchAll();

            // Build final array: first product, then FJ product at position 2, then rest
            $featured = [];
            if (!empty($other_products)) {
                $featured[] = array_shift($other_products); // Position 1
            }
            if ($fj_product) {
                $featured[] = $fj_product; // Position 2 (Floral Jewellery)
            }
            $featured = array_merge($featured, $other_products); // Rest (positions 3-8)

            foreach ($featured as $prod):
                $prod_price = ($prod['sell_price'] > 0) ? $prod['sell_price'] : $prod['price'];
                $discount = 0;
                if ($prod['regular_price'] > 0 && $prod['sell_price'] > 0) {
                    $discount = round((($prod['regular_price'] - $prod['sell_price']) / $prod['regular_price']) * 100);
                }
                // Link directly to the product detail page
                $prod_slug = !empty($prod['slug']) ? $prod['slug'] : (function($name, $id) {
                    $s = strtolower(trim($name));
                    $s = preg_replace('/[^a-z0-9\s-]/', '', $s);
                    $s = preg_replace('/[\s-]+/', '-', $s);
                    return trim($s, '-') . '-' . $id;
                })($prod['name'], $prod['id']);
                $prod_link = 'flowers/' . $prod_slug;
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card" style="cursor:pointer;" onclick="window.location='<?= $prod_link ?>'">
                    <div class="pc-img-wrap">
                        <a href="<?= $prod_link ?>">
                            <img src="<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" loading="lazy" width="400" height="500">
                        </a>
                        <?php if ($discount > 0): ?>
                        <div class="pc-badge"><?= $discount ?>% OFF</div>
                        <?php endif; ?>
                        <div class="pc-actions">
                            <a href="<?= $prod_link ?>" class="pc-action-btn" title="View Product" onclick="event.stopPropagation()">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="pc-body">
                        <div class="pc-name">
                            <a href="<?= $prod_link ?>" style="color:inherit; text-decoration:none;">
                                <?= htmlspecialchars($prod['name']) ?>
                            </a>
                        </div>
                        <div class="pc-price-row">
                            <div class="pc-price-group">
                                <span class="pc-price">৳<?= number_format($prod_price, 0) ?></span>
                                <?php if ($prod['regular_price'] > $prod_price): ?>
                                <span class="pc-old-price">৳<?= number_format($prod['regular_price'], 0) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="shop.php" class="btn btn-primary px-5 py-2 rounded-pill">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-3">
            <h2 class="section-title fw-bold">Why Choose Us?</h2>
            <p class="text-muted mt-2">We deliver happiness with every bouquet</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon icon-green">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h4 class="fw-bold mb-3">100% Fresh Flowers</h4>
                    <p class="text-muted">Sourced directly from gardens to ensure maximum freshness and quality for your loved ones.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon icon-blue">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Same Day Delivery</h4>
                    <p class="text-muted">Order before 2 PM and get your flowers delivered the same day across Dhaka city.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon icon-orange">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Best Prices</h4>
                    <p class="text-muted">Premium quality bouquets at affordable prices that fit your budget perfectly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $r_name   = trim(htmlspecialchars($_POST['r_name']));
    $r_loc    = trim(htmlspecialchars($_POST['r_location'] ?? ''));
    $r_rating = max(1, min(5, (int)$_POST['r_rating']));
    $r_text   = trim(htmlspecialchars($_POST['r_review']));
    if ($r_name && $r_text) {
        $pdo->prepare("INSERT INTO reviews (name, location, rating, review) VALUES (?,?,?,?)")
            ->execute([$r_name, $r_loc, $r_rating, $r_text]);
        $review_success = true;
    }
}
$reviews = $pdo->query("SELECT * FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6")->fetchAll();
$bg_colors = ['667eea','764ba2','d63384','f093fb','25d366','ff6b6b'];
?>

<!-- Customer Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="text-center mb-3">
            <h2 class="fw-bold mb-2">What Our Customers Say</h2>
        </div>

        <?php if (!empty($reviews)): ?>
        <div class="row g-4 mb-3" id="reviewsGrid">
            <?php foreach ($reviews as $i => $rev): ?>
            <div class="col-md-4 review-item" <?= $i >= 3 ? 'style="display:none;"' : '' ?>>
                <div class="testimonial-card">
                    <div class="stars mb-3">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="fas fa-star" style="color:<?= $s <= $rev['rating'] ? '#fbbf24' : '#ccc' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testimonial-text">"<?= htmlspecialchars($rev['review']) ?>"</p>
                    <div class="customer-info">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($rev['name']) ?>&background=<?= $bg_colors[$i % count($bg_colors)] ?>&color=fff&size=60"
                             class="customer-avatar" alt="<?= htmlspecialchars($rev['name']) ?>" loading="lazy" width="40" height="40">
                        <div>
                            <div class="customer-name"><?= htmlspecialchars($rev['name']) ?></div>
                            <?php if ($rev['location']): ?>
                            <div class="customer-location"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($rev['location']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($reviews) > 3): ?>
        <div class="text-center mb-3">
            <button id="showMoreReviews" onclick="
                document.querySelectorAll('.review-item').forEach(function(el){ el.style.display=''; });
                this.style.display='none';
            " style="background:rgba(255,255,255,0.15); color:#fff; border:2px solid rgba(255,255,255,0.4); border-radius:50px; padding:8px 28px; font-size:13px; font-weight:600; cursor:pointer;">
                <i class="fas fa-chevron-down me-2"></i>Show More Reviews
            </button>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <!-- Submit Review Form -->
        <div style="background:rgba(255,255,255,0.12); backdrop-filter:blur(10px); border-radius:20px; padding:32px; max-width:560px; margin:0 auto;">
            <h5 class="fw-bold text-white text-center mb-4">✍️ Share Your Experience</h5>

            <?php if (!empty($review_success)): ?>
                <div class="alert" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:10px; text-align:center;">
                    🎉 Thank you! Your review will appear after approval.
                </div>
            <?php else: ?>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-12">
                        <input type="text" name="r_name" class="form-control" placeholder="Your Name *" required
                               value="<?= htmlspecialchars($_SESSION['user_customer_name'] ?? '') ?>"
                               <?= isset($_SESSION['user_customer_id']) ? 'readonly' : '' ?>
                               style="border-radius:10px; border:none; background:rgba(255,255,255,0.2); color:#fff;">
                    </div>
                    <div class="col-12">
                        <label class="text-white small mb-1">Rating</label>
                        <div class="star-rating" style="font-size:28px; cursor:pointer;">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                            <span class="star" data-val="<?= $s ?>" style="color:#fbbf24;">★</span>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="r_rating" id="ratingInput" value="5">
                    </div>
                    <div class="col-12">
                        <textarea name="r_review" class="form-control" rows="3" placeholder="Write your review *" required
                                  style="border-radius:10px; border:none; background:rgba(255,255,255,0.2); color:#fff; resize:none;"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="submit_review"
                                style="background:#fff; color:#d63384; border:none; border-radius:50px; padding:10px 32px; font-weight:700; font-size:14px; width:100%;">
                            Submit Review
                        </button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.star').forEach(function(star) {
    star.addEventListener('click', function() {
        var val = parseInt(this.getAttribute('data-val'));
        document.getElementById('ratingInput').value = val;
        document.querySelectorAll('.star').forEach(function(s, i) {
            s.style.color = i < val ? '#fbbf24' : '#ccc';
        });
    });
    star.addEventListener('mouseover', function() {
        var val = parseInt(this.getAttribute('data-val'));
        document.querySelectorAll('.star').forEach(function(s, i) {
            s.style.color = i < val ? '#fbbf24' : '#ccc';
        });
    });
});
</script>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="fw-bold">Ready to Send Some Love?</h2>
        <p>Browse our collection and make someone's day special</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="shop.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold">
                <i class="fas fa-shopping-bag me-2"></i>Shop Now
            </a>
            <a href="https://wa.me/8801750810198" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold">
                <i class="fab fa-whatsapp me-2"></i>Contact Us
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
