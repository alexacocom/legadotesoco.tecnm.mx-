<?php
// auth.php - Sistema centralizado de autenticación y permisos
session_start();
require_once 'conexion.php';

// Si no hay sesión, redirigir al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

/**
 * Verifica si el usuario tiene uno de los roles permitidos.
 * Si no, lo redirige a una página de acceso denegado.
 */
function requiere_rol($roles_permitidos = []) {
    if (!isset($_SESSION['rol'])) {
        header("Location: login.php");
        exit();
    }
    if (!in_array($_SESSION['rol'], $roles_permitidos)) {
        header("Location: acceso_denegado.php");
        exit();
    }
}

/**
 * Devuelve true si el usuario es superadmin o admin.
 */
function es_admin() {
    return in_array($_SESSION['rol'] ?? '', ['superadmin', 'admin']);
}

/**
 * Devuelve true si el usuario es superadmin.
 */
function es_superadmin() {
    return ($_SESSION['rol'] ?? '') === 'superadmin';
}

/**
 * Devuelve true si el usuario es productor.
 */
function es_productor() {
    return ($_SESSION['rol'] ?? '') === 'productor';
}

/**
 * Devuelve true si el usuario es cliente.
 */
function es_cliente() {
    return ($_SESSION['rol'] ?? '') === 'cliente';
}
?>