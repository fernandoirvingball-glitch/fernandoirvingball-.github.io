<?php
require_once __DIR__ . "/includes/funciones.php";
$productos = obtener_productos();
$id = (int) ($_GET["id"] ?? 0);
$producto = buscar_producto_por_id($productos, $id);
$titulo = $producto ? $producto["nombre"] . " | Level Up Store" : "Producto no encontrado | Level Up Store";

include("includes/header.php");
include("includes/navbar.php");
?>

<main class="page-shell">
    <?php if (!$producto): ?>
        <section class="empty-state page-empty">
            <i class="fa-solid fa-circle-exclamation"></i>
            <h1>Producto no encontrado</h1>
            <p>El producto solicitado no existe en el catalogo.</p>
            <a class="btn btn-primary" href="productos.php">Volver al catalogo</a>
        </section>
    <?php else: ?>
        <section class="detail-layout">
            <div class="detail-art" style="--accent: <?= $producto["color"]; ?>">
                <img src="<?= $producto["imagen"]; ?>" alt="<?= $producto["nombre"]; ?>" referrerpolicy="no-referrer">
                <span><?= $producto["etiqueta"]; ?></span>
            </div>
            <article class="detail-info">
                <a class="text-link" href="productos.php"><i class="fa-solid fa-arrow-left"></i> Volver</a>
                <p class="eyebrow"><?= $producto["categoria"]; ?></p>
                <h1><?= $producto["nombre"]; ?></h1>
                <p><?= $producto["descripcion"]; ?></p>
                <strong class="detail-price"><?= formato_moneda($producto["precio"]); ?></strong>
                <p class="stock <?= $producto["stock"] > 0 ? "ok" : "no"; ?>">
                    <?= $producto["stock"] > 0 ? "Disponible: " . $producto["stock"] . " unidades" : "Sin stock"; ?>
                </p>

                <ul class="spec-list">
                    <?php foreach ($producto["detalle"] as $item): ?>
                        <li><i class="fa-solid fa-check"></i><?= $item; ?></li>
                    <?php endforeach; ?>
                </ul>

                <form action="carrito.php" method="post" class="detail-form">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="id" value="<?= $producto["id"]; ?>">
                    <label for="cantidad">Cantidad</label>
                    <input id="cantidad" name="cantidad" type="number" min="1" max="<?= $producto["stock"]; ?>" value="1">
                    <button class="btn btn-primary" type="submit">Agregar al carrito</button>
                </form>
            </article>
        </section>
    <?php endif; ?>
</main>

<?php include("includes/footer.php"); ?>
