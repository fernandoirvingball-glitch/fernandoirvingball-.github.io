<?php
require_once __DIR__ . "/includes/funciones.php";
iniciar_sesion_segura();
cerrar_sesion();

$base_url = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");

if ($base_url === "." || $base_url === "/") {
    $base_url = "";
}

header("Location: " . $base_url . "/login.php");
exit;
