<?php
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('SELECT * FROM products ORDER BY id ASC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
pageHeader('Produits');
?>
<div class="d-md-flex justify-content-between align-items-start mb-4 gap-3">
    <div>
        <h1>Produits</h1>
        <p class="mb-0">Choisissez un produit pour lire ou laisser un avis.</p>
    </div>
    <div>
        <span class="badge stats-badge bg-info text-dark py-2 px-3">Total: <?= count($products) ?></span>
    </div>
</div>
<div class="row g-4">
    <?php foreach ($products as $product): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card product-card h-100 shadow-sm p-3">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= h($product['name']) ?></h5>
                    <p class="card-text flex-grow-1"><?= h($product['description']) ?></p>
                    <a href="product.php?id=<?= h($product['id']) ?>" class="btn btn-primary mt-3">Voir le produit</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php
pageFooter();
