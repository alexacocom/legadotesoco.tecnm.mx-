<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

// Recibimos los filtros de la URL
$fecha_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : date('Y-m-01');
$fecha_fin = isset($_GET['fin']) ? $_GET['fin'] : date('Y-m-d');
$cliente_filtro = isset($_GET['cliente']) ? intval($_GET['cliente']) : '';

$where = "WHERE DATE(p.fecha_pedido) BETWEEN '$fecha_inicio' AND '$fecha_fin'";
if ($cliente_filtro > 0) {
    $where .= " AND p.usuario_id = $cliente_filtro";
}

$sql = "SELECT p.id, p.fecha_pedido, p.total, p.estado, u.nombre AS cliente 
        FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        $where 
        ORDER BY p.fecha_pedido DESC";
$resultado = $conexion->query($sql);

// Configuramos las cabeceras para forzar la descarga del archivo
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Pedidos_' . date('Ymd') . '.csv');

// Abrimos el flujo de salida (la pantalla se convierte en un archivo)
$output = fopen('php://output', 'w');

// Escribimos los títulos de las columnas
fputcsv($output, array('Numero de Pedido', 'Cliente', 'Fecha', 'Productos', 'Estado', 'Total'));

// Recorremos los datos y los escribimos
while ($row = $resultado->fetch_assoc()) {
    // Buscamos los productos de este pedido para ponerlos en una sola celda
    $id_p = $row['id'];
    $productos_texto = "";
    $detalles = $conexion->query("SELECT d.cantidad, pr.nombre FROM detalle_pedido d JOIN productos pr ON d.producto_id = pr.id WHERE d.pedido_id = $id_p");
    while($d = $detalles->fetch_assoc()){
        $productos_texto .= $d['cantidad'] . " x " . $d['nombre'] . " | ";
    }

    // Escribimos la fila
    fputcsv($output, array(
        '#' . $row['id'],
        $row['cliente'],
        date('d/m/Y', strtotime($row['fecha_pedido'])),
        $productos_texto,
        $row['estado'],
        '$' . number_format($row['total'], 2)
    ));
}

fclose($output);
exit();
?>