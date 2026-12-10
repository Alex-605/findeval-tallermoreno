<?php
session_start();
include_once __DIR__ . '/config.php';

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$archivo = $_GET['f'] ?? 'PRES-2026-001.txt';

if (!is_string($archivo) ||
    !preg_match('/\APRES-[0-9]{4}-[0-9]{3}\.(txt|pdf)\z/', $archivo)) {
    http_response_code(400);
    exit('Archivo no permitido');
}

$base = realpath(RUTA_PRESUPUESTOS);
$ruta = realpath(RUTA_PRESUPUESTOS . '/' . $archivo);

if (!$base || !$ruta ||
    dirname($ruta) !== $base || !is_file($ruta)) {
    http_response_code(404);
    exit('Presupuesto no encontrado');
}

readfile($ruta);

