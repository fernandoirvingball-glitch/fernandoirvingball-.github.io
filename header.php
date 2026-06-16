<?php
require_once __DIR__ . "/funciones.php";
iniciar_sesion_segura();
$pagina_actual = basename($_SERVER["PHP_SELF"]);
$base_url = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");

if ($base_url === "." || $base_url === "/") {
    $base_url = "";
}

proteger_pagina($pagina_actual, $base_url);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Level Up Store, tienda gamer ficticia con productos, servicio tecnico, contacto y carrito usando PHP.">
    <title><?= isset($titulo) ? $titulo : "Level Up Store"; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url; ?>/assets/css/style.css?v=2">
</head>
<body>
