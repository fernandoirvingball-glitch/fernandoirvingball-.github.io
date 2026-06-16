<?php
$titulo = "Carrito | Level Up Store";
include("includes/header.php");

$productos = obtener_productos();
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = limpiar_texto($_POST["accion"] ?? "");

    if ($accion === "agregar") {
        $id = (int) ($_POST["id"] ?? 0);
        $cantidad = (int) ($_POST["cantidad"] ?? 1);
        $producto = buscar_producto_por_id($productos, $id);

        if ($producto && $producto["stock"] > 0) {
            agregar_al_carrito($id, $cantidad);
            $mensaje = "Producto agregado al carrito correctamente.";
        } else {
            $mensaje = "No se pudo agregar el producto.";
        }
    }

    if ($accion === "eliminar") {
        eliminar_del_carrito((int) ($_POST["id"] ?? 0));
        $mensaje = "Producto eliminado del carrito.";
    }

    if ($accion === "vaciar") {
        vaciar_carrito();
        $mensaje = "Carrito vaciado.";
    }
}

include("includes/navbar.php");
?>

<main class="page-shell">
    <section class="page-hero small-hero">
        <span class="eyebrow"><i class="fa-solid fa-cart-shopping"></i> Sesiones PHP</span>
        <h1>Carrito de compras</h1>
        <p>Los productos agregados se guardan temporalmente en la sesion del usuario.</p>
    </section>

    <?php if ($mensaje !== ""): ?>
        <div class="notice"><?= $mensaje; ?></div>
    <?php endif; ?>

    <?php if (contar_items_carrito() === 0): ?>
        <section class="empty-state page-empty">
            <i class="fa-solid fa-basket-shopping"></i>
            <h2>Tu carrito esta vacio</h2>
            <p>Agrega productos del catalogo para preparar tu compra.</p>
            <a class="btn btn-primary" href="<?= $base_url; ?>/productos.php">
                <i class="fa-solid fa-arrow-left"></i>
                Seguir comprando
            </a>
        </section>
    <?php else: ?>
        <section class="cart-layout">
            <div class="cart-list">
                <?php foreach ($_SESSION["carrito"] as $id => $cantidad): ?>
                    <?php $producto = buscar_producto_por_id($productos, $id); ?>
                    <?php if ($producto): ?>
                        <article class="cart-item">
                            <div class="mini-art" style="--accent: <?= $producto["color"]; ?>">
                                <i class="fa-solid <?= $producto["icono"]; ?>"></i>
                            </div>
                            <div>
                                <h3><?= $producto["nombre"]; ?></h3>
                                <p><?= $producto["categoria"]; ?> | Cantidad: <?= $cantidad; ?></p>
                                <strong><?= formato_moneda($producto["precio"] * $cantidad); ?></strong>
                            </div>
                            <form method="post" action="carrito.php">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= $producto["id"]; ?>">
                                <button class="icon-btn danger" type="submit" aria-label="Eliminar producto">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <aside class="summary-panel">
                <h2>Resumen</h2>
                <p>Productos: <strong><?= contar_items_carrito(); ?></strong></p>
                <p>Total estimado:</p>
                <strong class="summary-total"><?= formato_moneda(total_carrito($productos)); ?></strong>
                <a class="btn btn-primary" href="contacto.php?tipo=compra">Enviar consulta</a>
                <a class="btn btn-secondary" href="<?= $base_url; ?>/productos.php">
                    <i class="fa-solid fa-arrow-left"></i>
                    Seguir comprando
                </a>
                <form method="post" action="carrito.php">
                    <input type="hidden" name="accion" value="vaciar">
                    <button class="btn btn-ghost" type="submit">Vaciar carrito</button>
                </form>
            </aside>
        </section>
    <?php endif; ?>
</main>

<?php include("includes/footer.php"); ?>
