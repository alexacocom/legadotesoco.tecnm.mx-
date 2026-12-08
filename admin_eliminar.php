<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conexion->query("DELETE FROM productos WHERE id = $id");
}

header("Location: admin_productos.php");
exit();
?>