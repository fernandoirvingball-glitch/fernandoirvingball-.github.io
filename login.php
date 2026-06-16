<?php
$titulo = "Login | Level Up Store";
require_once __DIR__ . "/includes/funciones.php";
iniciar_sesion_segura();
$base_url = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");

if ($base_url === "." || $base_url === "/") {
    $base_url = "";
}

if (esta_autenticado()) {
    header("Location: " . $base_url . "/index.php");
    exit;
}

$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = limpiar_texto($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (autenticar_usuario($email, $password)) {
        header("Location: " . $base_url . "/index.php");
        exit;
    }

    $error = "Correo o clave incorrectos.";
}

include("includes/header.php");
?>

<main class="auth-page">
    <section class="auth-shell">
        <div class="auth-panel auth-copy">
            <a class="brand auth-brand" href="<?= $base_url; ?>/login.php">
                <span class="brand-mark"><i class="fa-solid fa-gamepad"></i></span>
                <span><strong>Level Up</strong><small>Store</small></span>
            </a>
            <span class="eyebrow"><i class="fa-solid fa-shield-halved"></i> Acceso gamer</span>
            <h1>Entra a tu zona de compra</h1>
            <p>Inicia sesion para ver catalogo, carrito, servicio tecnico y contacto de Level Up Store.</p>

            <div class="auth-highlights">
                <article>
                    <i class="fa-solid fa-bolt"></i>
                    <strong>Rapido</strong>
                    <span>Acceso directo al catalogo.</span>
                </article>
                <article>
                    <i class="fa-solid fa-cart-shopping"></i>
                    <strong>Carrito</strong>
                    <span>Tu sesion guarda tus productos.</span>
                </article>
            </div>
        </div>

        <form class="auth-card" method="post" action="login.php">
            <div>
                <span class="eyebrow">Login</span>
                <h2>Bienvenido de vuelta</h2>
            </div>

            <?php if ($error !== ""): ?>
                <div class="error-box"><?= $error; ?></div>
            <?php endif; ?>

            <label for="email">Correo electronico</label>
            <input id="email" name="email" type="email" value="<?= $email; ?>" required autocomplete="email">

            <label for="password">Clave</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">

            <button class="btn btn-primary" type="submit">
                <i class="fa-solid fa-right-to-bracket"></i>
                Entrar
            </button>

            <p class="auth-switch">No tienes cuenta? <a href="<?= $base_url; ?>/registro.php">Registrate</a></p>
        </form>
    </section>
</main>

<?php include("includes/footer.php"); ?>
