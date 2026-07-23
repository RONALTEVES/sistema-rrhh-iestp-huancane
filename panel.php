<?php
session_start();
if (!isset($_SESSION["activo"])) { header("Location: login.php"); exit; }
require_once __DIR__ . '/config/conexion.php';
if (!isset($conn) && isset($conexion)) $conn = $conexion;

// ESTADÍSTICAS GENERALES
$total_personal = $conn->query("SELECT COUNT(*) AS total FROM personal")->fetch_assoc()['total'];
$personal_activo = $conn->query("SELECT COUNT(*) AS total FROM personal WHERE estado='Activo'")->fetch_assoc()['total'];
$carreras_activas = $conn->query("SELECT COUNT(*) AS total FROM carreras WHERE estado='Activa'")->fetch_assoc()['total'];
$capacitaciones = $conn->query("SELECT COUNT(*) AS total FROM capacitaciones")->fetch_assoc()['total'];
$desvinculados = $conn->query("SELECT COUNT(*) AS total FROM personal WHERE estado='Desvinculado'")->fetch_assoc()['total'];

// CÁLCULOS POR TIPO DE PERSONAL (CON CAMPO "cargo" QUE FUNCIONA)
$docentes = $conn->query("SELECT COUNT(*) AS total FROM personal WHERE cargo='Docente'")->fetch_assoc()['total'] ?? 0;
$admin = $conn->query("SELECT COUNT(*) AS total FROM personal WHERE cargo='Administrativo'")->fetch_assoc()['total'] ?? 0;
$auxiliar = $conn->query("SELECT COUNT(*) AS total FROM personal WHERE cargo='Auxiliar'")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Gestión - IESTP Huancané</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        institucional: {
                            azul: '#002b5c',
                            celeste: '#0056b3',
                            claro: '#f8fafc',
                            gris: '#64748b'
                        }
                    },
                    fontFamily: {
                        sans: ['Segoe UI', 'Roboto', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .tarjeta-resumen { @apply bg-white p-5 rounded-xl shadow-sm border-l-4 transition-all hover:shadow-md; }
            .acceso-rapido { @apply p-4 rounded-xl text-center transition-all hover:scale-[1.03] hover:shadow-sm; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">
    <!-- ENCABEZADO ORIGINAL QUE TIENES -->
    <header class="bg-institucional-azul text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="imagenes/logo_huancane.png" alt="Logo IESTP Huancané" class="h-10 w-auto">
                <div>
                    <h1 class="text-sm font-bold">IESTP Huancané</h1>
                    <p class="text-xs text-blue-200">Sistema Integral de Gestión de Recursos Humanos</p>
                </div>
            </div>
            <nav class="flex items-center gap-1 text-xs">
                <a href="panel.php" class="px-3 py-1.5 rounded-md bg-white/10 font-medium">Inicio</a>
                <div class="relative group">
                    <button class="px-3 py-1.5 rounded-md font-medium hover:bg-white/10">Personal <i class="fa fa-angle-down ml-0.5"></i></button>
                    <div class="absolute top-full left-0 mt-1 w-44 bg-white rounded-md shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="personal/registrar.php" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Registrar Personal</a>
                        <a href="personal/listar.php" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Listar Personal</a>
                        <a href="modulos/perfil_personal/buscar.php" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Perfil Completo</a>
                    </div>
                </div>
                <div class="relative group">
                    <button class="px-3 py-1.5 rounded-md font-medium hover:bg-white/10">Desarrollo <i class="fa fa-angle-down ml-0.5"></i></button>
                    <div class="absolute top-full left-0 mt-1 w-48 bg-white rounded-md shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="capacitacion/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Capacitaciones</a>
                        <a href="evaluacion/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Evaluación Desempeño</a>
                    </div>
                </div>
                <div class="relative group">
                    <button class="px-3 py-1.5 rounded-md font-medium hover:bg-white/10">Gestión Académica <i class="fa fa-angle-down ml-0.5"></i></button>
                    <div class="absolute top-full left-0 mt-1 w-52 bg-white rounded-md shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="carreras/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Carreras</a>
                        <a href="modulos/asignacion_carrera/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Capacitación por Carrera</a>
                        <a href="modulos/carga_horaria/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Carga Horaria</a>
                        <a href="modulos/capacitaciones_carreras/carga_lectiva/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Carga Lectiva</a>
                        <a href="modulos/registro_formacion/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Experiencia y Formación</a>
                    </div>
                </div>
                <div class="relative group">
                    <button class="px-3 py-1.5 rounded-md font-medium hover:bg-white/10">Gestión Laboral <i class="fa fa-angle-down ml-0.5"></i></button>
                    <div class="absolute top-full left-0 mt-1 w-52 bg-white rounded-md shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <a href="modulos/contratos/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Contratos</a>
                        <a href="modulos/asistencia/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Asistencia</a>
                        <a href="modulos/remuneraciones/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Remuneraciones</a>
                        <a href="desvinculacion/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Desvinculación</a>
                        <a href="modulos/licencias_permisos/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Licencias y Vacaciones</a>
                        <a href="modulos/historial_contratos/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro">Historial y Renovaciones</a>
                        <a href="modulos/gestion_convocatorias/" class="block px-4 py-2 text-gray-700 hover:bg-institucional-claro font-medium text-institucional-azul">📋 Convocatorias</a>
                    </div>
                </div>
                <a href="modulos/reportes/" class="px-3 py-1.5 rounded-md font-medium hover:bg-white/10">Reportes</a>
                <span class="px-3 py-1.5 text-blue-100 border-l border-white/20 ml-2">Bienvenido, Administrador</span>
                <a href="login.php?cerrar=sesion" class="bg-red-600 hover:bg-red-700 px-4 py-1.5 rounded-md font-medium transition-colors ml-1">
                    <i class="fa fa-sign-out mr-1"></i> Salir
                </a>
            </nav>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-institucional-azul">Resumen General del Sistema</h2>
            <p class="text-xs text-gray-500">Datos actualizados al <?= date('d/m/Y H:i') ?></p>
        </div>

        <!-- TARJETAS DE RESUMEN -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
            <div class="tarjeta-resumen border-blue-600">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Total Personal</p>
                <p class="text-2xl font-bold text-blue-800 flex items-center gap-2">
                    <?= $total_personal ?> <i class="fa fa-users text-blue-500"></i>
                </p>
            </div>
            <div class="tarjeta-resumen border-green-600">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Personal Activo</p>
                <p class="text-2xl font-bold text-green-700 flex items-center gap-2">
                    <?= $personal_activo ?> <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
                </p>
            </div>
            <div class="tarjeta-resumen border-purple-600">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Carreras Activas</p>
                <p class="text-2xl font-bold text-purple-700 flex items-center gap-2">
                    <?= $carreras_activas ?> <i class="fa fa-graduation-cap text-purple-500"></i>
                </p>
            </div>
            <div class="tarjeta-resumen border-amber-500">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Capacitaciones</p>
                <p class="text-2xl font-bold text-amber-700 flex items-center gap-2">
                    <?= $capacitaciones ?> <i class="fa fa-book text-amber-500"></i>
                </p>
            </div>
            <div class="tarjeta-resumen border-red-600">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Desvinculados</p>
                <p class="text-2xl font-bold text-red-700 flex items-center gap-2">
                    <?= $desvinculados ?> <i class="fa fa-user-times text-red-500"></i>
                </p>
            </div>
        </div>

        <!-- GRÁFICOS Y ACCESOS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Distribución por Tipo de Personal</h3>
                <canvas id="graficoBarras" height="260"></canvas>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Accesos Rápidos</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="personal/" class="acceso-rapido bg-blue-50">
                        <i class="fa fa-user-circle text-2xl text-blue-600"></i>
                        <p class="text-xs font-medium mt-1">Personal</p>
                    </a>
                    <a href="carreras/" class="acceso-rapido bg-purple-50">
                        <i class="fa fa-university text-2xl text-purple-600"></i>
                        <p class="text-xs font-medium mt-1">Carreras</p>
                    </a>
                    <a href="capacitacion/" class="acceso-rapido bg-amber-50">
                        <i class="fa fa-book text-2xl text-amber-600"></i>
                        <p class="text-xs font-medium mt-1">Capacitación</p>
                    </a>
                    <a href="evaluacion/" class="acceso-rapido bg-green-50">
                        <i class="fa fa-check-square-o text-2xl text-green-600"></i>
                        <p class="text-xs font-medium mt-1">Evaluación</p>
                    </a>
                    <a href="modulos/asistencia/" class="acceso-rapido bg-cyan-50">
                        <i class="fa fa-calendar text-2xl text-cyan-600"></i>
                        <p class="text-xs font-medium mt-1">Asistencia</p>
                    </a>
                    <a href="modulos/remuneraciones/" class="acceso-rapido bg-pink-50">
                        <i class="fa fa-money text-2xl text-pink-600"></i>
                        <p class="text-xs font-medium mt-1">Remuneraciones</p>
                    </a>
                    <a href="modulos/contratos/" class="acceso-rapido bg-orange-50">
                        <i class="fa fa-file-text-o text-2xl text-orange-600"></i>
                        <p class="text-xs font-medium mt-1">Contratos</p>
                    </a>
                    <a href="desvinculacion/" class="acceso-rapido bg-red-50">
                        <i class="fa fa-user-times text-2xl text-red-600"></i>
                        <p class="text-xs font-medium mt-1">Desvinculación</p>
                    </a>
                    <a href="modulos/asignacion_carrera/" class="acceso-rapido bg-blue-50">
                        <i class="fa fa-sitemap text-2xl text-blue-700"></i>
                        <p class="text-xs font-medium mt-1">Por Carrera</p>
                    </a>
                    <a href="modulos/carga_horaria/" class="acceso-rapido bg-yellow-50">
                        <i class="fa fa-clock-o text-2xl text-yellow-700"></i>
                        <p class="text-xs font-medium mt-1">Carga Horaria</p>
                    </a>
                    <a href="modulos/capacitaciones_carreras/carga_lectiva/" class="acceso-rapido bg-lime-50">
                        <i class="fa fa-book text-2xl text-lime-700"></i>
                        <p class="text-xs font-medium mt-1">Carga Lectiva</p>
                    </a>
                    <a href="modulos/registro_formacion/" class="acceso-rapido bg-emerald-50">
                        <i class="fa fa-graduation-cap text-2xl text-emerald-700"></i>
                        <p class="text-xs font-medium mt-1">Formación</p>
                    </a>
                    <a href="modulos/licencias_permisos/" class="acceso-rapido bg-teal-50">
                        <i class="fa fa-calendar-check-o text-2xl text-teal-700"></i>
                        <p class="text-xs font-medium mt-1">Licencias</p>
                    </a>
                    <a href="modulos/historial_contratos/" class="acceso-rapido bg-sky-50">
                        <i class="fa fa-exchange text-2xl text-sky-700"></i>
                        <p class="text-xs font-medium mt-1">Renovaciones</p>
                    </a>
                    <a href="modulos/reportes/" class="acceso-rapido bg-indigo-50">
                        <i class="fa fa-file-pdf-o text-2xl text-indigo-700"></i>
                        <p class="text-xs font-medium mt-1">Reportes</p>
                    </a>
                    <a href="modulos/perfil_personal/buscar.php" class="acceso-rapido bg-emerald-50">
                        <i class="fa fa-id-card text-2xl text-emerald-700"></i>
                        <p class="text-xs font-medium mt-1">Perfiles</p>
                    </a>
                    <a href="modulos/gestion_convocatorias/" class="acceso-rapido bg-red-50 col-span-2 border border-red-200">
                        <i class="fa fa-bullhorn text-2xl text-red-700"></i>
                        <p class="text-xs font-bold mt-1 text-red-800">CONVOCATORIAS</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- GRÁFICO DONA -->
        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 text-center">Estado General del Personal</h3>
            <div class="flex justify-center">
                <canvas id="graficoDona" width="300" height="300"></canvas>
            </div>
        </div>
    </main>

    <!-- GRÁFICOS CORREGIDOS -->
    <script>
        // GRÁFICO DE BARRAS ARREGLADO (ESCALA AUTOMÁTICA)
        new Chart(document.getElementById('graficoBarras'), {
            type: 'bar',
            data: {
                labels: ['Docentes', 'Administrativos', 'Auxiliares'],
                datasets: [{
                    label: 'Cantidad',
                    data: [<?=$docentes?>, <?=$admin?>, <?=$auxiliar?>],
                    backgroundColor: ['#002b5c', '#0056b3', '#4d7c0f'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true } // ✅ SE AJUSTA SOLO A TUS NÚMEROS
                },
                plugins: { legend: { display: false } }
            }
        });

        new Chart(document.getElementById('graficoDona'), {
            type: 'doughnut',
            data: {
                labels: ['Activo', 'Inactivo'],
                datasets: [{
                    data: [<?=$personal_activo?>, <?= $total_personal - $personal_activo ?>],
                    backgroundColor: ['#10b981', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '60%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</body>
</html>