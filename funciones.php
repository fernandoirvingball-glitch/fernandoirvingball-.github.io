<?php
function iniciar_sesion_segura()
{
    if (session_status() === PHP_SESSION_NONE) {
        $ruta_sesiones = __DIR__ . "/../data/sessions";

        if (!is_dir($ruta_sesiones)) {
            mkdir($ruta_sesiones, 0777, true);
        }

        session_save_path($ruta_sesiones);
        session_start();
    }

    if (!isset($_SESSION["carrito"])) {
        $_SESSION["carrito"] = [];
    }
}

function ruta_usuarios()
{
    return __DIR__ . "/../data/usuarios.json";
}

function cargar_usuarios()
{
    $ruta = ruta_usuarios();

    if (!file_exists($ruta)) {
        file_put_contents($ruta, json_encode([], JSON_PRETTY_PRINT));
    }

    $contenido = file_get_contents($ruta);
    $usuarios = json_decode($contenido, true);

    return is_array($usuarios) ? $usuarios : [];
}

function guardar_usuarios($usuarios)
{
    file_put_contents(ruta_usuarios(), json_encode($usuarios, JSON_PRETTY_PRINT));
}

function buscar_usuario_por_email($email)
{
    $email = strtolower(trim($email));

    foreach (cargar_usuarios() as $usuario) {
        if (strtolower(trim($usuario["email"] ?? "")) === $email) {
            return $usuario;
        }
    }

    return null;
}

function registrar_usuario($nombre, $email, $password)
{
    $nombre = limpiar_texto($nombre);
    $email = strtolower(limpiar_texto($email));
    $password = trim($password);
    $errores = [];

    if (strlen($nombre) < 3) {
        $errores[] = "Tu nombre debe tener al menos 3 caracteres.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresa un correo electronico valido.";
    }

    if (strlen($password) < 6) {
        $errores[] = "La clave debe tener al menos 6 caracteres.";
    }

    if (buscar_usuario_por_email($email)) {
        $errores[] = "Ese correo ya esta registrado.";
    }

    if (count($errores) > 0) {
        return $errores;
    }

    $usuarios = cargar_usuarios();
    $usuarios[] = [
        "id" => uniqid("user_", true),
        "nombre" => $nombre,
        "email" => $email,
        "password" => password_hash($password, PASSWORD_DEFAULT),
        "creado" => date("Y-m-d H:i:s")
    ];

    guardar_usuarios($usuarios);
    return [];
}

function autenticar_usuario($email, $password)
{
    iniciar_sesion_segura();
    $email = strtolower(limpiar_texto($email));
    $password = (string) $password;
    $usuario = buscar_usuario_por_email($email);

    if (!$usuario || !isset($usuario["password"]) || !password_verify($password, $usuario["password"])) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION["usuario"] = [
        "id" => $usuario["id"],
        "nombre" => $usuario["nombre"],
        "email" => $usuario["email"]
    ];

    return true;
}

function usuario_actual()
{
    iniciar_sesion_segura();
    return $_SESSION["usuario"] ?? null;
}

function esta_autenticado()
{
    return usuario_actual() !== null;
}

function cerrar_sesion()
{
    iniciar_sesion_segura();
    unset($_SESSION["usuario"]);
}

function proteger_pagina($pagina_actual, $base_url)
{
    $paginas_publicas = ["login.php", "registro.php"];

    if (!in_array($pagina_actual, $paginas_publicas, true) && !esta_autenticado()) {
        header("Location: " . $base_url . "/login.php");
        exit;
    }
}

function obtener_productos()
{
    include __DIR__ . "/../data/productos.php";
    return $productos;
}

function buscar_producto_por_id($productos, $id)
{
    foreach ($productos as $producto) {
        if ((int) $producto["id"] === (int) $id) {
            return $producto;
        }
    }

    return null;
}

function formato_moneda($monto)
{
    return "S/ " . number_format((float) $monto, 2);
}

function productos_destacados($productos, $limite = 4)
{
    $destacados = [];

    foreach ($productos as $producto) {
        if ($producto["destacado"]) {
            $destacados[] = $producto;
        }

        if (count($destacados) >= $limite) {
            break;
        }
    }

    return $destacados;
}

function categorias_disponibles($productos)
{
    $categorias = [];

    foreach ($productos as $producto) {
        $categorias[$producto["categoria"]] = true;
    }

    return array_keys($categorias);
}

function contar_items_carrito()
{
    iniciar_sesion_segura();
    return array_sum($_SESSION["carrito"]);
}

function agregar_al_carrito($id, $cantidad = 1)
{
    iniciar_sesion_segura();
    $id = (int) $id;
    $cantidad = max(1, (int) $cantidad);

    if (!isset($_SESSION["carrito"][$id])) {
        $_SESSION["carrito"][$id] = 0;
    }

    $_SESSION["carrito"][$id] += $cantidad;
}

function eliminar_del_carrito($id)
{
    iniciar_sesion_segura();
    $id = (int) $id;

    if (isset($_SESSION["carrito"][$id])) {
        unset($_SESSION["carrito"][$id]);
    }
}

function vaciar_carrito()
{
    iniciar_sesion_segura();
    $_SESSION["carrito"] = [];
}

function total_carrito($productos)
{
    iniciar_sesion_segura();
    $total = 0;

    foreach ($_SESSION["carrito"] as $id => $cantidad) {
        $producto = buscar_producto_por_id($productos, $id);
        if ($producto) {
            $total += $producto["precio"] * $cantidad;
        }
    }

    return $total;
}

function limpiar_texto($valor)
{
    return trim(htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8"));
}

function validar_contacto($datos)
{
    $errores = [];

    if (strlen($datos["nombre"]) < 3) {
        $errores[] = "Escribe un nombre valido de al menos 3 caracteres.";
    }

    if (!filter_var($datos["email"], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresa un correo electronico valido.";
    }

    if ($datos["tipo"] === "") {
        $errores[] = "Selecciona el tipo de consulta.";
    }

    if (strlen($datos["mensaje"]) < 10) {
        $errores[] = "El mensaje debe tener al menos 10 caracteres.";
    }

    return $errores;
}
