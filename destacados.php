<section class="section">
    <div class="section-heading row-heading">
        <div>
            <span>Productos destacados</span>
            <h2>Equipos listos para jugar</h2>
        </div>
        <a class="text-link" href="productos.php">Ver todos <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="product-grid">
        <?php foreach ($destacados as $producto): ?>
            <article class="product-card">
                <div class="product-art" style="--accent: <?= $producto["color"]; ?>">
                    <img src="<?= $producto["imagen"]; ?>" alt="<?= $producto["nombre"]; ?>" loading="lazy" referrerpolicy="no-referrer">
                    <span><?= $producto["etiqueta"]; ?></span>
                </div>
                <div class="product-body">
                    <p><?= $producto["categoria"]; ?></p>
                    <h3><?= $producto["nombre"]; ?></h3>
                    <strong><?= formato_moneda($producto["precio"]); ?></strong>
                    <div class="product-actions">
                        <a class="btn-mini" href="detalle.php?id=<?= $producto["id"]; ?>">Detalle</a>
                        <form action="carrito.php" method="post">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="id" value="<?= $producto["id"]; ?>">
                            <button class="icon-btn" type="submit" aria-label="Agregar al carrito">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
