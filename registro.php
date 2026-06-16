<?php
$titulo = "Registro | Level Up Store";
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

$datos = [
    "nombre" => "",
    "email" => ""
];
$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $datos = [
        "nombre" => limpiar_texto($_POST["nombre"] ?? ""),
        "email" => limpiar_texto($_POST["email"] ?? "")
    ];

    $errores = registrar_usuario($datos["nombre"], $datos["email"], $_POST["password"] ?? "");

    if (count($errores) === 0 && autenticar_usuario($datos["email"], $_POST["password"] ?? "")) {
        header("Location: " . $base_url . "/index.php");
        exit;
    }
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
            <span class="eyebrow"><i class="fa-solid fa-user-plus"></i> Nuevo jugador</span>
            <h1>Crea tu cuenta y entra al lobby</h1>
            <p>Registrate para acceder al sitio, consultar productos y armar tu carrito desde una sesion segura.</p>

            <div class="auth-scoreboard">
                <strong>36</strong>
                <span>productos listos para revisar</span>
            </div>
        </div>

        <form class="auth-card" method="post" action="registro.php">
            <div>
                <span class="eyebrow">Registro</span>
                <h2>Crear cuenta</h2>
            </div>

            <?php if (count($errores) > 0): ?>
                <div class="error-box">
                    <?php foreach ($errores as $error): ?>
                        <p><?= $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <label for="nombre">Nombre completo</label>
            <input id="nombre" name="nombre" type="text" value="<?= $datos["nombre"]; ?>" required autocomplete="name">

            <label for="email">Correo electronico</label>
            <input id="email" name="email" type="email" value="<?= $datos["email"]; ?>" required autocomplete="email">

            <label for="password">Clave</label>
            <input id="password" name="password" type="password" minlength="6" required autocomplete="new-password">

            <button class="btn btn-primary" type="submit">
                <i class="fa-solid fa-user-check"></i>
                Registrarme
            </button>

            <p class="auth-switch">Ya tienes cuenta? <a href="<?= $base_url; ?>/login.php">Inicia sesion</a></p>
        </form>
    </section>
</main>

<?php include("includes/footer.php"); ?>
