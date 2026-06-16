<header class="site-header">
    <nav class="navbar" aria-label="Navegacion principal">
        <a class="brand" href="<?= $base_url; ?>/index.php" aria-label="Ir al inicio">
            <span class="brand-mark"><i class="fa-solid fa-gamepad"></i></span>
            <span>
                <strong>Level Up</strong>
                <small>Store</small>
            </span>
        </a>

        <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <ul class="menu">
            <li><a class="<?= $pagina_actual === "index.php" ? "activo" : ""; ?>" href="<?= $base_url; ?>/index.php">Inicio</a></li>
            <li><a class="<?= $pagina_actual === "productos.php" || $pagina_actual === "detalle.php" ? "activo" : ""; ?>" href="<?= $base_url; ?>/productos.php">Productos</a></li>
            <li><a class="<?= $pagina_actual === "servicio.php" ? "activo" : ""; ?>" href="<?= $base_url; ?>/servicio.php">Servicio tecnico</a></li>
            <li><a class="<?= $pagina_actual === "contacto.php" ? "activo" : ""; ?>" href="<?= $base_url; ?>/contacto.php">Contacto</a></li>
            <?php $usuario_nav = usuario_actual(); ?>
            <?php if ($usuario_nav): ?>
                <li>
                    <span class="user-pill">
                        <i class="fa-solid fa-user"></i>
                        <?= $usuario_nav["nombre"]; ?>
                    </span>
                </li>
            <?php endif; ?>
            <li>
                <a class="cart-link <?= $pagina_actual === "carrito.php" ? "activo" : ""; ?>" href="<?= $base_url; ?>/carrito.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Carrito</span>
                    <b><?= contar_items_carrito(); ?></b>
                </a>
            </li>
            <li><a href="<?= $base_url; ?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Salir</a></li>
        </ul>
    </nav>
</header>
