<?php
session_start();
include_once __DIR__ . '/config.php';

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];

    if ($foto['error'] !== UPLOAD_ERR_OK) {
        $mensaje = 'Error al subir el archivo';
    } elseif ($foto['size'] > 5 * 1024 * 1024) {
        $mensaje = 'La imagen supera los 5 MB';
    } else {
        $tipos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($foto['tmp_name']);

        if (!isset($tipos[$tipo]) ||
            getimagesize($foto['tmp_name']) === false) {
            $mensaje = 'Formato de imagen no permitido';
        } else {
            $nombre = bin2hex(random_bytes(16)) . '.' . $tipos[$tipo];
            $destino = RUTA_UPLOADS . '/' . $nombre;

            if (move_uploaded_file($foto['tmp_name'], $destino)) {
                $mensaje = 'Foto guardada correctamente';
            } else {
                $mensaje = 'No se pudo guardar la foto';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Subir foto - Taller Moreno</title>
</head>
<body>
<h2>Foto del vehiculo</h2>

<p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>

<form method="post" action="subir.php" enctype="multipart/form-data">
<input type="file" name="foto" accept="image/jpeg,image/png" required>
<button type="submit">Guardar</button>
</form>

<p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
