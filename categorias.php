<?php $categorias = categorias_disponibles($productos); ?>
<section class="section">
    <div class="section-heading">
        <span>Explora por categoria</span>
        <h2>Todo para subir FPS y comodidad</h2>
    </div>

    <div class="category-grid">
        <?php foreach ($categorias as $categoria): ?>
            <a class="category-card" href="productos.php?categoria=<?= urlencode($categoria); ?>">
                <i class="fa-solid fa-layer-group"></i>
                <strong><?= $categoria; ?></strong>
                <span>Ver productos</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
