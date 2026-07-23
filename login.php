<?php
session_start();
require_once __DIR__ . '/config/conexion.php';

// Cerrar sesión y borrar lo guardado
if (isset($_GET['cerrar']) && $_GET['cerrar'] == 'sesion') {
    session_destroy();
    setcookie("usuario_sistema", "", time() - 3600, "/");
    header("Location: login.php");
    exit;
}

// Cargar usuario guardado si hay
$usuario_guardado = isset($_COOKIE['usuario_sistema']) ? $_COOKIE['usuario_sistema'] : "";

// Si ya está dentro, ir al panel
if (isset($_SESSION["activo"])) {
    header("Location: panel.php");
    exit;
}

$error = "";
if ($_POST) {
    $usuario = trim($_POST['usuario']);
    $clave_ingresada = trim($_POST['clave']);
    $recordar = isset($_POST['recordar']) ? 1 : 0;

    $consulta = $conn->prepare("SELECT * FROM usuarios WHERE usuario=? AND estado='Activo'");
    $consulta->bind_param("s", $usuario);
    $consulta->execute();
    $res = $consulta->get_result();
    
    if ($res->num_rows === 1) {
        $datos = $res->fetch_assoc();
        // Verificación segura de contraseña
        if (password_verify($clave_ingresada, $datos['clave'])) {
            $_SESSION["activo"] = true;
            $_SESSION["id_usuario"] = $datos['id_usuario'];
            $_SESSION["nombre"] = $datos['nombre_completo'];

            if ($recordar == 1) {
                setcookie("usuario_sistema", $usuario, time() + (86400 * 30), "/");
            } else {
                setcookie("usuario_sistema", "", time() - 3600, "/");
            }

            header("Location: panel.php");
            exit;
        } else {
            $error = "⚠️ Usuario o contraseña incorrectos";
        }
    } else {
        $error = "⚠️ Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - IESTP Huancané</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <style>
        body { background: linear-gradient(135deg, #002b5c 0%, #0056b3 100%); min-height: 100vh; }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <img src="imagenes/logo_huancane.png" alt="Logo" class="h-16 mx-auto mb-3">
            <h2 class="text-xl font-bold text-[#002b5c]">Sistema de Gestión RRHH</h2>
            <p class="text-sm text-gray-500">IESTP Huancané</p>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded text-sm">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                <div class="relative">
                    <i class="fa fa-user absolute left-3 top-2.5 text-gray-400"></i>
                    <input type="text" name="usuario" value="<?= $usuario_guardado ?>" required class="w-full pl-10 pr-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <div class="relative">
                    <i class="fa fa-lock absolute left-3 top-2.5 text-gray-400"></i>
                    <input type="password" name="clave" required class="w-full pl-10 pr-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="recordar" id="recordar" class="w-4 h-4">
                <label for="recordar" class="text-sm text-gray-600">Recordar mi usuario</label>
            </div>

            <button type="submit" class="w-full bg-[#002b5c] hover:bg-[#001a3a] text-white py-2.5 rounded-lg font-medium">
                <i class="fa fa-sign-in mr-2"></i> Ingresar
            </button>
        </form>
    </div>
</body>
</html>