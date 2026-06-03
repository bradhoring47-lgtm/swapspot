<?php
session_start();
require_once 'config/db.php';

$listings = $pdo->query(
    'SELECT l.*, u.location, u.full_name,
     (SELECT img_url FROM listing_images WHERE listing_id = l.listing_id ORDER BY sort_order LIMIT 1) AS img_url
     FROM listings l
     JOIN users u ON u.user_id = l.seller_id
     WHERE l.status = "active"
     ORDER BY l.created_at DESC LIMIT 12'
)->fetchAll();

$cats = $pdo->query('SELECT * FROM categories WHERE parent_cat_id IS NULL')->fetchAll();

function time_ago($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60)     return 'just now';
    if ($time < 3600)   return floor($time/60) . ' mins ago';
    if ($time < 86400)  return floor($time/3600) . ' hours ago';
    return floor($time/86400) . ' days ago';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwapSpot — Buy &amp; Sell Near You</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🔄 SwapSpot</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <form class="d-flex mx-auto" action="search.php" method="GET">
                <input class="form-control me-2" type="search" name="q" placeholder="Search listings...">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </form>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="create-listing.php">+ Sell</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php">My Account</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-banner text-center">
    <div class="container">
        <h1>Buy, Sell &amp; Swap — Anything, Anywhere</h1>
        <p class="lead">South Africa's favourite C2C marketplace</p>
        <a href="#listings" class="btn btn-primary btn-lg me-2">Browse Listings</a>
        <a href="create-listing.php" class="btn btn-outline-light btn-lg">Sell an Item</a>
    </div>
</section>

<section class="py-3 bg-light border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php" class="btn btn-sm btn-outline-secondary">All</a>
            <?php foreach ($cats as $cat): ?>
                <a href="index.php?cat=<?= $cat['cat_id'] ?>" class="btn btn-sm btn-outline-secondary">
                    <?= htmlspecialchars($cat['cat_name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<main class="container my-4" id="listings">
    <h4 class="mb-3">Recently Added</h4>
    <?php if (empty($listings)): ?>
        <div class="alert alert-info">No listings yet. <a href="create-listing.php">Be the first to sell!</a></div>
    <?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($listings as $listing): ?>
        <div class="col">
            <div class="card h-100 listing-card">
                <?php
                    $imgUrl = !empty($listing['img_url'])
                        ? '/' . ltrim($listing['img_url'], '/')
                        : '/img/placeholder.jpg';
                ?>
                <img src="<?= htmlspecialchars($imgUrl) ?>"
                     class="card-img-top"
                     alt="<?= htmlspecialchars($listing['title']) ?>"
                     style="height:200px;object-fit:cover;">
                <div class="card-body">
                    <h6 class="card-title"><?= htmlspecialchars($listing['title']) ?></h6>
                    <p class="text-primary fw-bold mb-1">R <?= number_format($listing['price'], 2) ?></p>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($listing['location'] ?? '') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted"><?= time_ago($listing['created_at']) ?></small>
                    <span class="badge bg-secondary"><?= htmlspecialchars($listing['condition'] ?? '') ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">&copy; 2025 SwapSpot &nbsp;|&nbsp;
        <a href="#" class="text-white">About</a> &nbsp;|&nbsp;
        <a href="#" class="text-white">Contact</a> &nbsp;|&nbsp;
        <a href="#" class="text-white">Terms</a>
    </p>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
