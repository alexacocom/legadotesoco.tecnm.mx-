<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

// Filtros por fecha y cliente
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-01');
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-d');
$cliente_filtro = isset($_GET['cliente']) ? intval($_GET['cliente']) : '';

$where = "WHERE DATE(p.fecha_pedido) BETWEEN '$fecha_inicio' AND '$fecha_fin'";
if ($cliente_filtro > 0) {
    $where .= " AND p.usuario_id = $cliente_filtro";
}

// Consultamos los pedidos
$sql = "SELECT p.id, p.fecha_pedido, p.total, p.estado, u.nombre AS cliente 
        FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        $where 
        ORDER BY p.fecha_pedido DESC";
$resultado = $conexion->query($sql);

// Variables para el resumen
$total_pedidos = 0;
$pedidos_pendientes = 0;
$pedidos_completados = 0;
$ingresos_totales = 0;

$pedidos_array = [];
while ($p = $resultado->fetch_assoc()) {
    $pedidos_array[] = $p;
    $total_pedidos++;
    $ingresos_totales += $p['total'];
    
    if ($p['estado'] == 'Pendiente') $pedidos_pendientes++;
    elseif ($p['estado'] == 'Completado') $pedidos_completados++;
}

$clientes = $conexion->query("SELECT id, nombre FROM usuarios WHERE rol = 'cliente'");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Reportes de Pedidos y Ventas</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Estilo para ocultar botones al imprimir a PDF */
        @media print {
            .sidebar, .barra-superior, .tarjeta-filtros, .btn-acciones, .no-print { display: none !important; }
            .contenido-principal { padding: 0; }
            body { background: white; }
            .tarjeta { box-shadow: none; border: none; padding: 0; }
            table th { background: #eee !important; color: #000 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR -->
        <aside class="sidebar no-print">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="admin.php">🏠 Inicio</a></li>
                    <li><a href="admin_productos.php">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php" class="activo">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Reporte General (Pedidos y Ventas)</h1>
                
                <!-- BOTONES DE DESCARGA -->
                <div class="btn-acciones" style="display:flex; gap:10px;">
                    <a href="exportar_csv.php?inicio=<?php echo $fecha_inicio; ?>&fin=<?php echo $fecha_fin; ?>&cliente=<?php echo $cliente_filtro; ?>" class="btn btn-secundario" style="text-decoration:none;">⬇️ Descargar CSV</a>
                    <button onclick="window.print()" class="btn btn-primario" style="text-decoration:none;">🖨️ Descargar PDF</button>
                </div>
            </div>

            <!-- Formulario de Filtros -->
            <div class="tarjeta tarjeta-filtros">
                <form method="GET" style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end;">
                    <div class="form-group" style="margin:0; flex:1;">
                        <label>Desde:</label>
                        <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" style="padding:10px; border:1px solid #ddd; border-radius:8px; width:100%;">
                    </div>
                    <div class="form-group" style="margin:0; flex:1;">
                        <label>Hasta:</label>
                        <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>" style="padding:10px; border:1px solid #ddd; border-radius:8px; width:100%;">
                    </div>
                    <div class="form-group" style="margin:0; flex:1;">
                        <label>Cliente:</label>
                        <select name="cliente" style="padding:10px; border:1px solid #ddd; border-radius:8px; width:100%;">
                            <option value="">Todos los clientes</option>
                            <?php while($c = $clientes->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>" <?php if($cliente_filtro == $c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primario" style="padding:10px 20px; height:42px;">Filtrar</button>
                </form>
            </div>

            <!-- Título que solo aparece al imprimir en PDF -->
            <div style="display:none; text-align:center; margin-bottom:20px;" class="solo-print">
                <h2>Reporte de Pedidos - Legado</h2>
                <p>Periodo: <?php echo date('d/m/Y', strtotime($fecha_inicio)); ?> al <?php echo date('d/m/Y', strtotime($fecha_fin)); ?></p>
            </div>

            <!-- Resumen: Combinación de Pedidos y Ventas -->
            <div class="grid-estadisticas">
                <div class="estadistica-card">
                    <div class="icono">📋</div>
                    <div class="info">
                        <h3><?php echo $total_pedidos; ?></h3>
                        <p>Total de Pedidos</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">⏳</div>
                    <div class="info">
                        <h3><?php echo $pedidos_pendientes; ?></h3>
                        <p>Pendientes</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">✅</div>
                    <div class="info">
                        <h3><?php echo $pedidos_completados; ?></h3>
                        <p>Completados</p>
                    </div>
                </div>
                <div class="estadistica-card" style="border-left: 4px solid var(--verde-principal);">
                    <div class="icono">💰</div>
                    <div class="info">
                        <h3>$<?php echo number_format($ingresos_totales, 2); ?></h3>
                        <p>Ingresos del Periodo</p>
                    </div>
                </div>
            </div>

            <!-- Tabla del Reporte -->
            <div class="tarjeta">
                <h3>Detalle de pedidos y ventas en el periodo seleccionado</h3>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Productos Solicitados</th>
                                <th>Estado</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pedidos_array) > 0): ?>
                                <?php foreach($pedidos_array as $r): ?>
                                    <tr>
                                        <td><strong>#<?php echo $r['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($r['cliente']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($r['fecha_pedido'])); ?></td>
                                        <td>
                                            <?php 
                                            $id_p = $r['id'];
                                            $detalles = $conexion->query("SELECT d.cantidad, pr.nombre FROM detalle_pedido d JOIN productos pr ON d.producto_id = pr.id WHERE d.pedido_id = $id_p");
                                            while($d = $detalles->fetch_assoc()){
                                                echo "• " . $d['cantidad'] . " x " . htmlspecialchars($d['nombre']) . "<br>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $clase_etiqueta = 'pendiente';
                                                if ($r['estado'] == 'En proceso') $clase_etiqueta = 'en-proceso';
                                                if ($r['estado'] == 'En camino') $clase_etiqueta = 'en-camino';
                                                if ($r['estado'] == 'Completado') $clase_etiqueta = 'completado';
                                            ?>
                                            <span class="etiqueta <?php echo $clase_etiqueta; ?>"><?php echo $r['estado']; ?></span>
                                        </td>
                                        <td style="font-weight:bold; color:var(--verde-principal);">$<?php echo number_format($r['total'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:20px;">No hay pedidos registrados en este periodo.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>