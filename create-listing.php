<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cats = $pdo->query('SELECT * FROM categories WHERE parent_cat_id IS NULL')->fetchAll();
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price       = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $price_type  = $_POST['price_type'];
    $condition   = $_POST['condition'];
    $cat_id      = (int) $_POST['cat_id'];
    $seller_id   = $_SESSION['user_id'];

    if ($title && $price && $cat_id) {
        $stmt = $pdo->prepare(
            'INSERT INTO listings (seller_id, cat_id, title, description, price, price_type, `condition`, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, "active")'
        );
        $stmt->execute([$seller_id, $cat_id, $title, $description, $price, $price_type, $condition]);
        $listing_id = $pdo->lastInsertId();

        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                if ($_FILES['images']['error'][$i] === 0) {
                    $ext   = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                    $fname = uniqid('img_') . '.' . strtolower($ext);
                    $dest  = 'uploads/' . $fname;
                    move_uploaded_file($tmp, $dest);
                    $imgStmt = $pdo->prepare(
                        'INSERT INTO listing_images (listing_id, img_url, sort_order) VALUES (?,?,?)'
                    );
                    $imgStmt->execute([$listing_id, $dest, $i + 1]);
                }
            }
        }
        $success = 'Listing created successfully!';
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell an Item — SwapSpot</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🔄 SwapSpot</a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Back to Home</a>
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="mb-4" style="color:#1A3C5E">Create a Listing</h3>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. iPhone 13 Pro" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category *</label>
                            <select name="cat_id" class="form-select" required>
                                <option value="">Select a category</option>
                                <?php foreach ($cats as $cat): ?>
                                    <option value="<?= $cat['cat_id'] ?>"><?= htmlspecialchars($cat['cat_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label fw-bold">Price (R) *</label>
                                <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="col">
                                <label class="form-label fw-bold">Price Type</label>
                                <select name="price_type" class="form-select">
                                    <option value="fixed">Fixed</option>
                                    <option value="negotiable">Negotiable</option>
                                    <option value="free">Free</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Condition *</label>
                            <select name="condition" class="form-select" required>
                                <option value="new">New</option>
                                <option value="like_new">Like New</option>
                                <option value="good">Good</option>
                                <option value="fair">Fair</option>
                                <option value="poor">Poor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Describe your item..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Images (max 8)</label>
                            <input type="file" name="images[]" id="listing-images"
                                   class="form-control" multiple accept="image/*">
                            <div id="image-preview" class="mt-2 d-flex flex-wrap gap-2"></div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Publish Listing</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
