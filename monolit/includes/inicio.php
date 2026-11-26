<?php
// Se incluye al principio de TODAS las páginas.
require_once __DIR__ . '/../clases/Conexion.php';
require_once __DIR__ . '/../clases/Sprint.php';
require_once __DIR__ . '/../clases/Item.php';

// Estados posibles de una acción (valor en BD => texto para mostrar)
$estados = [
    'pendiente'   => 'Pendiente',
    'cumplida'    => 'Cumplida',
    'no_cumplida' => 'No cumplida',
];

// Función corta para mostrar texto de forma segura en HTML
function h($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
