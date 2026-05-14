<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../config/Database.php';

// Nota: este proyecto centraliza la conexión en config/Database.php.
// Modelos adicionales solo si existen y se usan en esta vista.
// require_once __DIR__ . '/../model/Membresia.php';
// require_once __DIR__ . '/../model/Cliente.php';
// require_once __DIR__ . '/../model/Pagos.php';

// Verificar sesión
AuthController::verificarSesion();

// Cargar datos reales para el dashboard
try {
    $db = (new Database())->conectar();
    
    // 1. Socios Activos (clientes con membresía activa)
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT c.id_cliente) as total 
        FROM clientes c
        INNER JOIN membresias m ON c.id_cliente = m.id_cliente
        WHERE m.estado = 'activa' AND m.fecha_fin >= CURDATE()
    ");
    $stmt->execute();
    $sociosActivos = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // 2. Vencimientos de hoy
    $stmt = $db->prepare("
        SELECT COUNT(*) as total 
        FROM membresias 
        WHERE estado = 'activa' AND fecha_fin = CURDATE()
    ");
    $stmt->execute();
    $vencimientosHoy = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // 3. Ingresos del mes actual
    $stmt = $db->prepare("
        SELECT SUM(monto) as total 
        FROM pagos 
        WHERE MONTH(fecha_pago) = MONTH(CURDATE()) 
        AND YEAR(fecha_pago) = YEAR(CURDATE())
        AND estado = 'completado'
    ");
    $stmt->execute();
    $ingresosMes = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // 4. Nuevos registros (últimos 7 días)
    $stmt = $db->prepare("
        SELECT COUNT(*) as total 
        FROM clientes 
        WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ");
    $stmt->execute();
    $nuevosRegistros = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // 5. Vencimientos próximos (3-5 días)
    $stmt = $db->prepare("
        SELECT c.nombre, c.apellido, mp.nombre as plan, m.fecha_fin
        FROM membresias m
        INNER JOIN clientes c ON m.id_cliente = c.id_cliente
        INNER JOIN planes_membresia mp ON m.id_plan = mp.id_plan
        WHERE m.estado = 'activa' 
        AND m.fecha_fin BETWEEN DATE_ADD(CURDATE(), INTERVAL 3 DAY) 
        AND DATE_ADD(CURDATE(), INTERVAL 5 DAY)
        ORDER BY m.fecha_fin ASC
        LIMIT 5
    ");
    $stmt->execute();
    $proximosVencer = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 6. Top planes más vendidos
    $stmt = $db->prepare("
        SELECT mp.nombre as plan, COUNT(m.id_membresia) as total
        FROM membresias m
        INNER JOIN planes_membresia mp ON m.id_plan = mp.id_plan
        WHERE m.fecha_inicio >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY m.id_plan
        ORDER BY total DESC
        LIMIT 3
    ");
    $stmt->execute();
    $topPlanes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Error en dashboard: " . $e->getMessage());
    // Valores por defecto en caso de error
    $sociosActivos = $vencimientosHoy = $ingresosMes = $nuevosRegistros = 0;
    $proximosVencer = [];
    $topPlanes = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de gestión para Gymnasio Manuel Garay">
    <meta name="author" content="Manuel Garay - Gymnasio Manuel Garay">
    
    <!-- Chart.js para gráficos profesionales -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Dashboard | Gymnasio Manuel Garay</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo Gymnasio Manuel Garay">
                <h1>Gymnasio Manuel Garay</h1>
            </div>
            <div class="lineaSupDerecha">
                <span>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></span>
                <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
            </div>
        </section>
        <section class="lineaInferior">
           <nav>
                <ul>
                    <li><a href="home.php" class="active">Inicio</a></li>
                    <li><a href="membresias.php">Membresías</a></li>
                    <li><a href="asistencias.php">Asistencias</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="entrenadores.php">Entrenadores</a></li>
                </ul>
            </nav>
            <div class="buscar">
                <div class="cajaBuscar">
                    <img src="../imagenes/lupa.png" alt="buscar">
                    <input type="text" id="txtBuscar" placeholder="Buscar cliente o membresía...">
                    <button>Buscar</button>
                    <img src="../imagenes/lupa.png" alt="icono de buscar">
                    <input type="text" name="txtBuscar" id="txtBuscar" placeholder="Buscar producto o pedido...">
                </div>
            </div>
        </section>
    </header>

    <main>
        <section class="menu_vertical">
            <ul>
                <li><a href="home.php" class="active"> Dashboard</a></li>
                <li><a href="cliente.php"> Gestión de Clientes</a></li>
                <li><a href="membresias.php"> Planes y Membresías</a></li>
                <li><a href="asistencias.php"> Control de Asistencia</a></li>
                <li><a href="entrenadores.php"> Cuerpo Técnico</a></li>
                <li><a href="pagos.php"> Pagos y Facturación</a></li>
                <li><a href="reportes.php"> Reportes</a></li>
            </ul>
        </section>

        <section class="contenido">
            <div class="dashboard-container">
                <!-- Tarjetas de Indicadores -->
                <div class="indicadores-grid">
                    <div class="widget-card">
                        <div class="widget-icon socios-icon">👥</div>
                        <div class="widget-info">
                            <div class="widget-value"><?php echo number_format($sociosActivos); ?></div>
                            <div class="widget-label">Socios Activos</div>
                            <div class="widget-trend positive">↑ 12% vs mes anterior</div>
                        </div>
                    </div>
                    
                    <div class="widget-card">
                        <div class="widget-icon vence-icon">⚠️</div>
                        <div class="widget-info">
                            <div class="widget-value"><?php echo $vencimientosHoy; ?></div>
                            <div class="widget-label">Vencimientos Hoy</div>
                            <div class="widget-trend <?php echo $vencimientosHoy > 0 ? 'negative' : 'positive'; ?>">
                                <?php echo $vencimientosHoy > 0 ? '¡Atención requerida!' : 'Sin vencimientos'; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="widget-card">
                        <div class="widget-icon ingresos-icon">💰</div>
                        <div class="widget-info">
                            <div class="widget-value">S/ <?php echo number_format($ingresosMes, 2); ?></div>
                            <div class="widget-label">Ingresos del Mes</div>
                            <div class="widget-trend positive">Meta: S/ 10,000</div>
                        </div>
                    </div>
                    
                    <div class="widget-card">
                        <div class="widget-icon nuevos-icon">✨</div>
                        <div class="widget-info">
                            <div class="widget-value"><?php echo $nuevosRegistros; ?></div>
                            <div class="widget-label">Nuevos Registros</div>
                            <div class="widget-trend positive">Últimos 7 días</div>
                        </div>
                    </div>
                </div>

                <!-- Sección Principal con Grid -->
                <div class="dashboard-grid">
                    <!-- Tabla de Vencimientos Próximos -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <h3>📅 Vencimientos Próximos (3-5 días)</h3>
                            <a href="membresias.php?filter=proximas_vencer" class="btn-link">Ver todos →</a>
                        </div>
                        <div class="panel-content">
                            <?php if (empty($proximosVencer)): ?>
                                <div class="empty-state">
                                    <span>🎉</span>
                                    <p>No hay vencimientos próximos</p>
                                </div>
                            <?php else: ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Cliente</th>
                                            <th>Plan</th>
                                            <th>Fecha Vencimiento</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($proximosVencer as $cliente): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></td>
                                            <td><?php echo htmlspecialchars($cliente['plan']); ?></td>
                                            <td class="date-warning"><?php echo date('d/m/Y', strtotime($cliente['fecha_fin'])); ?></td>
                                            <td>
                                                <button class="btn-sm btn-renew" onclick="renovarMembresia(<?php echo $cliente['id_cliente']; ?>)">
                                                    Renovar
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Asistencia Rápida Mejorada -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <h3>✅ Asistencia Rápida</h3>
                            <span class="badge">Registro inmediato</span>
                        </div>
                        <div class="panel-content">
                            <form id="asistenciaForm" method="POST" action="asistencias.php" class="asistencia-form">
                                <div class="input-group">
                                    <input type="text" name="dni" id="dniAsistencia" 
                                           placeholder="Ingrese DNI del cliente" 
                                           pattern="[0-9]{8}" 
                                           title="DNI debe tener 8 dígitos"
                                           required>
                                    <button type="submit" name="accion" value="registrar_asistencia" class="btn-primary">
                                        Registrar Entrada
                                    </button>
                                </div>
                                <div id="clienteInfo" class="cliente-info" style="display:none;"></div>
                            </form>
                            
                            <div class="quick-stats">
                                <div class="stat">
                                    <span class="stat-label">Asistencias hoy:</span>
                                    <span class="stat-value" id="asistenciasHoy">Cargando...</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Horario pico:</span>
                                    <span class="stat-value">18:00 - 20:00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección de Gráficos y Análisis -->
                <div class="dashboard-grid full-width">
                    <div class="dashboard-panel chart-panel">
                        <div class="panel-header">
                            <h3>📊 Planes más Vendidos (Último mes)</h3>
                            <select id="periodoChart" class="chart-selector">
                                <option value="30">Último mes</option>
                                <option value="90">Último trimestre</option>
                                <option value="365">Último año</option>
                            </select>
                        </div>
                        <div class="panel-content">
                            <canvas id="planesChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                    
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <h3>🏆 Top Planes</h3>
                        </div>
                        <div class="panel-content">
                            <?php if (empty($topPlanes)): ?>
                                <div class="empty-state">
                                    <span>📊</span>
                                    <p>No hay datos suficientes</p>
                                </div>
                            <?php else: ?>
                                <div class="top-planes-list">
                                    <?php foreach ($topPlanes as $index => $plan): ?>
                                    <div class="top-plan-item">
                                        <div class="plan-rank">#<?php echo $index + 1; ?></div>
                                        <div class="plan-info">
                                            <div class="plan-name"><?php echo htmlspecialchars($plan['plan']); ?></div>
                                            <div class="plan-count"><?php echo $plan['total']; ?> membresías</div>
                                        </div>
                                        <div class="plan-percentage">
                                            <?php 
                                            $total = array_sum(array_column($topPlanes, 'total'));
                                            $percentage = $total > 0 ? round(($plan['total'] / $total) * 100) : 0;
                                            echo $percentage . '%';
                                            ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Actividad Reciente -->
                <div class="dashboard-panel full-width">
                    <div class="panel-header">
                        <h3>🕒 Actividad Reciente</h3>
                        <a href="reportes.php" class="btn-link">Ver reporte completo →</a>
                    </div>
                    <div class="panel-content">
                        <div id="actividadReciente">
                            <!-- Aquí se cargaría vía AJAX la actividad reciente -->
                            <div class="loading-spinner">Cargando actividad...</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <section class="redes_sociales">
            <div class="redes">
                <img src="../imagenes/facebook.png" alt="FB"><a href="#">Facebook</a>
            </div>
            <div class="redes">
                <img src="../imagenes/whatsapp.png" alt="WA"><a href="#">Whatsapp</a>
            </div>
            <div class="redes">
                <img src="../imagenes/instagram.png" alt="IG"><a href="#">Instagram</a>
            </div>
        </section>
        <section class="contacto">
            <p>© 2026 Gymnasio Manuel Garay - Todos los derechos reservados</p>
            <a href="quienes.php">Nuestra Historia</a>
            <a href="contacto.php">Soporte Técnico</a>
        </section>
    </footer>

    <script>
    // Inicializar gráfico con Chart.js
    let planesChart;
    
    function cargarGrafico(periodo = 30) {
        fetch(`api/planes_stats.php?periodo=${periodo}`)
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('planesChart').getContext('2d');
                
                if (planesChart) {
                    planesChart.destroy();
                }
                
                planesChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.planes,
                        datasets: [{
                            label: 'Cantidad de membresías',
                            data: data.cantidades,
                            backgroundColor: 'rgba(108, 92, 231, 0.8)',
                            borderColor: 'rgba(108, 92, 231, 1)',
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.raw} membresías`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error cargando gráfico:', error);
                document.getElementById('planesChart').parentElement.innerHTML = 
                    '<div class="error-message">Error cargando gráfico</div>';
            });
    }
    
    // Cargar asistencias del día
    function cargarAsistenciasHoy() {
        fetch('api/asistencias_hoy.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('asistenciasHoy').textContent = data.total;
            })
            .catch(error => {
                document.getElementById('asistenciasHoy').textContent = 'Error';
            });
    }
    
    // Buscar cliente por DNI para asistencia rápida
    document.getElementById('dniAsistencia').addEventListener('blur', function() {
        const dni = this.value;
        if (dni.length === 8) {
            fetch(`api/buscar_cliente.php?dni=${dni}`)
                .then(response => response.json())
                .then(data => {
                    const clienteInfo = document.getElementById('clienteInfo');
                    if (data.encontrado) {
                        clienteInfo.innerHTML = `
                            <div class="alert alert-success">
                                ✅ Cliente encontrado: ${data.nombre} ${data.apellido}
                                <br>Plan: ${data.plan} | Estado: ${data.estado}
                            </div>
                        `;
                        clienteInfo.style.display = 'block';
                    } else {
                        clienteInfo.innerHTML = `
                            <div class="alert alert-warning">
                                ⚠️ Cliente no encontrado o sin membresía activa
                            </div>
                        `;
                        clienteInfo.style.display = 'block';
                    }
                });
        }
    });
    
    // Cargar actividad reciente
    function cargarActividadReciente() {
        fetch('api/actividad_reciente.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('actividadReciente');
                if (data.length === 0) {
                    container.innerHTML = '<div class="empty-state">No hay actividad reciente</div>';
                    return;
                }
                
                container.innerHTML = data.map(item => `
                    <div class="actividad-item">
                        <div class="actividad-icon">${item.icono}</div>
                        <div class="actividad-info">
                            <div class="actividad-descripcion">${item.descripcion}</div>
                            <div class="actividad-tiempo">${item.tiempo}</div>
                        </div>
                    </div>
                `).join('');
            })
            .catch(error => {
                document.getElementById('actividadReciente').innerHTML = 
                    '<div class="error-message">Error cargando actividad</div>';
            });
    }
    
    // Función para renovar membresía
    function renovarMembresia(idCliente) {
        window.location.href = `membresias.php?action=renovar&id=${idCliente}`;
    }
    
    // Event listeners
    document.getElementById('periodoChart')?.addEventListener('change', function() {
        cargarGrafico(this.value);
    });
    
    // Inicializar todo al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        cargarGrafico(30);
        cargarAsistenciasHoy();
        cargarActividadReciente();
        
        // Auto-refrescar cada 30 segundos
        setInterval(cargarAsistenciasHoy, 30000);
    });
    </script>
</body>
</html>