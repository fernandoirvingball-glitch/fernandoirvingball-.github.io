<?php
$titulo = "Servicio Tecnico | Level Up Store";
include("includes/header.php");
include("includes/navbar.php");

$servicios = [
    ["nombre" => "Mantenimiento gamer", "precio" => 79, "detalle" => "Limpieza interna, cambio de pasta termica y revision de temperaturas."],
    ["nombre" => "Upgrade de rendimiento", "precio" => 120, "detalle" => "Instalacion de RAM, SSD, tarjeta grafica o fuente certificada."],
    ["nombre" => "Diagnostico de consola", "precio" => 49, "detalle" => "Revision de encendido, puertos, almacenamiento y mandos."],
    ["nombre" => "Armado de PC", "precio" => 180, "detalle" => "Montaje, orden de cables, BIOS, drivers y pruebas de estabilidad."]
];
?>

<main class="page-shell">
    <section class="page-hero service-hero">
        <span class="eyebrow"><i class="fa-solid fa-screwdriver-wrench"></i> Servicio tecnico</span>
        <h1>Tu equipo vuelve a la partida.</h1>
        <p>Diagnostico, mantenimiento y upgrades para que tu setup no se quede congelado justo antes del clutch.</p>
        <a class="btn btn-primary" href="contacto.php?tipo=servicio">Solicitar revision</a>
    </section>

    <section class="section">
        <div class="section-heading">
            <span>Servicios</span>
            <h2>Soluciones principales</h2>
        </div>

        <div class="service-grid">
            <?php foreach ($servicios as $servicio): ?>
                <article class="service-card">
                    <i class="fa-solid fa-gear"></i>
                    <h3><?= $servicio["nombre"]; ?></h3>
                    <p><?= $servicio["detalle"]; ?></p>
                    <strong>Desde <?= formato_moneda($servicio["precio"]); ?></strong>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="process-section">
        <div>
            <span class="eyebrow">Proceso</span>
            <h2>Como trabajamos</h2>
        </div>
        <ol class="process-list">
            <li><strong>1. Registro:</strong> El cliente envia su problema por el formulario.</li>
            <li><strong>2. Diagnostico:</strong> Revisamos el equipo y confirmamos costo estimado.</li>
            <li><strong>3. Reparacion:</strong> Aplicamos mantenimiento, cambio o configuracion.</li>
            <li><strong>4. Entrega:</strong> Probamos el equipo y damos recomendaciones de uso.</li>
        </ol>
    </section>
</main>

<?php include("includes/footer.php"); ?>
