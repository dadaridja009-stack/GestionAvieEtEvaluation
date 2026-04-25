<?php
require_once __DIR__ . '/config.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    redirect('products.php');
}

if (isset($_GET['delete_review']) && isLoggedIn()) {
    $reviewId = (int)$_GET['delete_review'];
    $deleteStmt = $pdo->prepare('DELETE FROM reviews WHERE id = :id AND user_id = :user_id');
    $deleteStmt->execute([':id' => $reviewId, ':user_id' => $_SESSION['user_id']]);
    redirect('product.php?id=' . $productId);
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isLoggedIn()) {
        redirect('login.php');
    }

    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $errors[] = 'La note doit être entre 1 et 5.';
    }
    if ($comment === '') {
        $errors[] = 'Le commentaire est requis.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (:product_id, :user_id, :rating, :comment)');
        $stmt->execute([
            ':product_id' => $productId,
            ':user_id' => $_SESSION['user_id'],
            ':rating' => $rating,
            ':comment' => $comment,
        ]);
        redirect('product.php?id=' . $productId);
    }
}

$reviewStmt = $pdo->prepare(
    'SELECT r.*, u.name AS author_name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.product_id = :product_id ORDER BY r.created_at DESC'
);
$reviewStmt->execute([':product_id' => $productId]);
$reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);

$statsStmt = $pdo->prepare('SELECT COUNT(*) AS total, AVG(rating) AS average FROM reviews WHERE product_id = :product_id');
$statsStmt->execute([':product_id' => $productId]);
$productStats = $statsStmt->fetch(PDO::FETCH_ASSOC);

$pageTitle = 'Produit : ' . $product['name'];
pageHeader($pageTitle);
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card product-card shadow-sm mb-4 p-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h1 class="h3 mb-3"><?= h($product['name']) ?></h1>
                        <p class="mb-3 text-muted"><?= h($product['description']) ?></p>
                        <a href="products.php" class="btn btn-secondary">Retour aux produits</a>
                    </div>
                    <div class="text-end">
                        <div class="mb-2">
                            <span class="badge stats-badge bg-primary">Avis : <?= (int)$productStats['total'] ?></span>
                        </div>
                        <div class="star-rating fs-5">
                            <?= str_repeat('★', $productStats['average'] ? (int)round($productStats['average']) : 0) ?>
                            <?= str_repeat('☆', 5 - ($productStats['average'] ? (int)round($productStats['average']) : 0)) ?>
                        </div>
                        <?php if ($productStats['average']): ?>
                            <small class="text-muted">Moyenne : <?= number_format($productStats['average'], 1) ?>/5</small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card review-card shadow-sm mb-4 p-4">
            <div class="card-body">
                <h2 class="h4 mb-4">Commentaires</h2>
                <?php if (empty($reviews)): ?>
                    <p class="text-muted">Aucun avis pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong><?= h($review['author_name']) ?></strong>
                                <span class="badge bg-primary"><?= h($review['rating']) ?>/5</span>
                            </div>
                            <p class="mb-2"><?= nl2br(h($review['comment'])) ?></p>
                            <small class="text-muted">Publié le <?= h($review['created_at']) ?></small>
                            <?php if (isLoggedIn() && $_SESSION['user_id'] === (int)$review['user_id']): ?>
                                <div class="mt-3">
                                    <a href="product.php?id=<?= h($productId) ?>&delete_review=<?= h($review['id']) ?>" class="btn btn-sm btn-danger">Supprimer mon avis</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card form-card shadow-sm p-4">
            <div class="card-body">
                <h2 class="h4 mb-4">Laisser un avis</h2>
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= h($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (!isLoggedIn()): ?>
                    <p>Vous devez être connecté pour laisser un avis.</p>
                    <a class="btn btn-primary" href="login.php">Se connecter</a>
                <?php else: ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Note</label>
                            <select name="rating" class="form-select" required>
                                <option value="">Sélectionner</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>" <?= isset($_POST['rating']) && (int)$_POST['rating'] === $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Commentaire</label>
                            <textarea name="comment" class="form-control" rows="5" required><?= h($_POST['comment'] ?? '') ?></textarea>
                        </div>
                        <button class="btn btn-success w-100">Envoyer mon avis</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
pageFooter();
