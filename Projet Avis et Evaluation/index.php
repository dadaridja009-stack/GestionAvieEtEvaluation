<?php
require_once __DIR__ . '../Projet Avis et Evaluation/config.php';
pageHeader('Avie et Evaluation');
?>
<div class="hero mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <span class="badge bg-light text-primary mb-3">Plateforme d'avis</span>
            <h1 class="display-5 fw-bold">Donnez votre avis sur des produits que vous aimez</h1>
            <p class="lead mx-auto">Inscrivez-vous, choisissez un produit, notez-le et partagez votre expérience avec la communauté.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                <a class="btn btn-light btn-lg px-4" href="register.php">Créer un compte</a>
                <a class="btn btn-outline-light btn-lg px-4" href="products.php">Voir les produits</a>
            </div>
        </div>
    </div>
</div>
<div class="row text-center g-4">
    <div class="col-md-4">
        <div class="card feature-card p-4 h-100">
            <div class="card-body">
                <h5 class="card-title">Inscription facile</h5>
                <p class="card-text">Créez un compte en quelques clics et commencez à partager vos avis tout de suite.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card p-4 h-100">
            <div class="card-body">
                <h5 class="card-title">Produits sélectionnés</h5>
                <p class="card-text">Découvrez des produits populaires, comparez les notes et choisissez celui qui vous attire.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card p-4 h-100">
            <div class="card-body">
                <h5 class="card-title">Avis authentiques</h5>
                <p class="card-text">Lisez des commentaires réels et supprimez vos avis à tout moment si nécessaire.</p>
            </div>
        </div>
    </div>
</div>
<?php
pageFooter();
