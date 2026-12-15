<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
            <span>Les articles de cette catégorie.</span>
        </div>

        <?php if (empty($produits)): ?>
            <p>Aucun produit dans cette catégorie.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($produits as $produit): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="item">
                            <div class="thumb">
                                <img src="/assets/images/<?= htmlspecialchars($produit['photo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="down-content">
                                <h4><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h4>
                                <span>$<?= number_format((float) $produit['prix'], 2) ?></span>
                                <ul class="stars">
                                    <?php for ($etoile = 0; $etoile < (int) $produit['note']; $etoile++): ?>
                                        <li><i class="fa fa-star"></i></li>
                                    <?php endfor; ?>
                                </ul>
                                <p><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>