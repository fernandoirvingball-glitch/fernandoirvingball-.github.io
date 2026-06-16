<?php
$titulo = "Inicio | Level Up Store";
include("includes/header.php");
include("includes/navbar.php");

$productos = obtener_productos();
$destacados = productos_destacados($productos, 4);
?>

<main>
    <?php include("includes/hero.php"); ?>
    <?php include("includes/ventajas.php"); ?>
    <?php include("includes/categorias.php"); ?>
    <?php include("includes/destacados.php"); ?>
    <?php include("includes/marcas.php"); ?>
</main>

<?php include("includes/footer.php"); ?>
