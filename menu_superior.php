<?php
if (!isset($_SESSION["activo"])) return;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Recursos Humanos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0F4C81',
                        secondary: '#2A9D8F',
                        neutral: '#F8FAFC',
                        texto: '#1E293B',
                        peligro: '#DC2626'
                    },
                    fontFamily: {
                        sans: ['Segoe UI', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-neutral text-texto">

<!-- 📌 YA NO ESTÁ LA BARRA DE MENÚ -->

<!-- ÁREA DE CONTENIDO -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">