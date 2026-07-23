<?php
session_start();
if (isset($_SESSION["activo"]) && $_SESSION["activo"] === true) {
    header("Location: panel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>IESP Huancané | Sistema de Gestión de RRHH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#004699',
                        secondary: '#002F6C',
                        neutral: '#222222',
                        light: '#F8FAFC'
                    },
                    fontFamily: {
                        inter: ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background: linear-gradient(160deg, #F0F5FF 0%, #D9E6FF 100%);
            min-height: 100vh;
        }
        .card-shadow {
            box-shadow: 0 12px 35px rgba(0, 70, 153, 0.15);
        }
        .btn-entrada {
            transition: all 0.25s ease;
        }
        .btn-entrada:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 70, 153, 0.22);
        }
        /* Ajustes extra para pantallas pequeñas */
        @media (max-width: 480px) {
            .card {
                padding: 2rem 1.5rem;
            }
            .icon-circle {
                width: 5rem;
                height: 5rem;
            }
            .icon-circle i {
                font-size: 2.25rem;
            }
        }
    </style>
</head>
<body class="font-inter flex flex-col items-center justify-center p-4 sm:p-5">

    <div class="card w-full max-w-md bg-white rounded-2xl card-shadow p-8 sm:p-10 text-center">
        <!-- Icono institucional -->
        <div class="flex justify-center mb-6">
            <div class="icon-circle w-24 h-24 bg-primary/10 rounded-full flex items-center justify-center">
                <i class="fa fa-university text-5xl text-primary"></i>
            </div>
        </div>

        <!-- Saludo -->
        <h2 class="text-lg sm:text-xl font-medium text-primary mb-4">
            BIENVENIDO AL SISTEMA
        </h2>

        <!-- Nombre de la institución -->
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-neutral leading-tight mb-3">
            INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO
        </h1>
        <h3 class="text-xl sm:text-2xl font-semibold text-primary mb-5">HUANCANÉ</h3>

        <!-- Descripción -->
        <p class="text-gray-600 text-base mb-8">
            Sistema Integrado de Gestión de Recursos Humanos
        </p>

        <!-- Botón de acceso -->
        <a href="login.php" class="btn-entrada block w-full bg-primary hover:bg-secondary text-white font-semibold py-3 sm:py-3.5 px-4 rounded-lg text-base sm:text-lg">
            <i class="fa fa-sign-in mr-2"></i> Ingresar al Sistema
        </a>

        <!-- Información inferior -->
        <div class="mt-9 pt-6 border-t border-gray-100 text-sm text-gray-500">
            Versión 1.0 | © 2026 IESP Huancané<br>
            Todos los derechos reservados
        </div>
    </div>

    <footer class="mt-6 text-center text-gray-600 text-xs sm:text-sm">
        Soporte técnico: soporte@iesphuancane.edu.pe
    </footer>

</body>
</html>