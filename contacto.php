<?php
$titulo = "Contacto | Level Up Store";
include("includes/header.php");

$datos = [
    "nombre" => "",
    "email" => "",
    "telefono" => "",
    "tipo" => limpiar_texto($_GET["tipo"] ?? ""),
    "mensaje" => ""
];
$errores = [];
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $datos = [
        "nombre" => limpiar_texto($_POST["nombre"] ?? ""),
        "email" => limpiar_texto($_POST["email"] ?? ""),
        "telefono" => limpiar_texto($_POST["telefono"] ?? ""),
        "tipo" => limpiar_texto($_POST["tipo"] ?? ""),
        "mensaje" => limpiar_texto($_POST["mensaje"] ?? "")
    ];

    $errores = validar_contacto($datos);
    $enviado = count($errores) === 0;
}

include("includes/navbar.php");
?>

<main class="page-shell">
    <section class="page-hero small-hero">
        <span class="eyebrow"><i class="fa-solid fa-comments"></i> Contacto</span>
        <h1>Consulta, reserva o cotiza tu setup</h1>
        <p>Formulario con metodo POST y validaciones para datos del cliente.</p>
    </section>

    <section class="contact-layout">
        <article class="contact-card">
            <h2>Datos del negocio</h2>
            <p><i class="fa-solid fa-location-dot"></i> Av. Gamer 404, zona comercial</p>
            <p><i class="fa-brands fa-whatsapp"></i> 999 456 123</p>
            <p><i class="fa-solid fa-envelope"></i> ventas@levelupstore.test</p>
            <p><i class="fa-solid fa-clock"></i> Lun - Sab, 10:00 a.m. - 8:00 p.m.</p>
            <div class="problem-box">
                <h3>Problematica detectada</h3>
                <p>Muchos clientes compran tecnologia gamer sin asesoria clara, comparan precios en redes y pierden tiempo preguntando stock, garantia y compatibilidad.</p>
            </div>
        </article>

        <form class="contact-form" method="post" action="contacto.php">
            <h2>Enviar consulta</h2>

            <?php if ($enviado): ?>
                <div class="success-box">
                    <strong>Mensaje enviado correctamente.</strong>
                    <p>Gracias, <?= $datos["nombre"]; ?>. Te contactaremos pronto sobre tu consulta de <?= $datos["tipo"]; ?>.</p>
                </div>
            <?php endif; ?>

            <?php if (count($errores) > 0): ?>
                <div class="error-box">
                    <?php foreach ($errores as $error): ?>
                        <p><?= $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <label for="nombre">Nombre completo</label>
            <input id="nombre" name="nombre" type="text" value="<?= $datos["nombre"]; ?>" required>

            <label for="email">Correo electronico</label>
            <input id="email" name="email" type="email" value="<?= $datos["email"]; ?>" required>

            <label for="telefono">Telefono</label>
            <input id="telefono" name="telefono" type="tel" value="<?= $datos["telefono"]; ?>" placeholder="Opcional">

            <label for="tipo">Tipo de consulta</label>
            <select id="tipo" name="tipo" required>
                <option value="">Selecciona una opcion</option>
                <option value="compra" <?= $datos["tipo"] === "compra" ? "selected" : ""; ?>>Compra de productos</option>
                <option value="servicio" <?= $datos["tipo"] === "servicio" ? "selected" : ""; ?>>Servicio tecnico</option>
                <option value="cotizacion" <?= $datos["tipo"] === "cotizacion" ? "selected" : ""; ?>>Cotizacion de setup</option>
            </select>

            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" required><?= $datos["mensaje"]; ?></textarea>

            <button class="btn btn-primary" type="submit">Enviar mensaje</button>
        </form>
    </section>
</main>

<?php include("includes/footer.php"); ?>
