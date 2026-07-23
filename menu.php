<?php
if (!isset($_SESSION["activo"])) {
    return;
}
?>
<nav class="bg-white shadow-md mb-6">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="index.php" class="text-xl font-bold text-blue-600">SISTEMA RRHH</a>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="modulos/personal/index.php" class="px-3 py-2 rounded hover:bg-blue-50 text-gray-700">Personal</a>
            <a href="modulos/remuneraciones/index.php" class="px-3 py-2 rounded hover:bg-blue-50 text-gray-700">Remuneraciones</a>
            <a href="capacitacion/index.php" class="px-3 py-2 rounded hover:bg-blue-50 text-gray-700">Capacitación</a>
            <a href="login.php?cerrar=1" class="px-3 py-2 rounded bg-red-50 text-red-600 hover:bg-red-100">Cerrar Sesión</a>
        </div>
    </div>
</nav>