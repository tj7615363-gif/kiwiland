<?php
session_start();
require_once '../config/database.php';

// No requerir login para buscar (público)
$database = new Database();
$db = $database->getConnection();

// Obtener categorías desde la base de datos
$query_categorias = "SELECT id, nombre FROM categorias WHERE activa = 1";
$stmt_categorias = $db->prepare($query_categorias);
$stmt_categorias->execute();
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Procesar búsqueda
$profesionales = [];
$filtros = [];

if ($_GET) {
    $conditions = [];
    $params = [];
    
    // Filtro por categoría
    if (!empty($_GET['categoria'])) {
        $conditions[] = "pc.categoria_id = ?";
        $params[] = intval($_GET['categoria']);
        $filtros['categoria'] = intval($_GET['categoria']);
    }
    
    // Filtro por especialidad
    if (!empty($_GET['especialidad'])) {
        $conditions[] = "(p.especialidad_principal LIKE ? OR u.nombre LIKE ? OR u.apellido LIKE ?)";
        $search_term = "%" . $_GET['especialidad'] . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $filtros['especialidad'] = $_GET['especialidad'];
    }
    
    // Filtro por ubicación (si tuvieras campo ubicación)
    if (!empty($_GET['ubicacion'])) {
        // Aquí puedes agregar filtro por ubicación cuando lo implementes
        $filtros['ubicacion'] = $_GET['ubicacion'];
    }

    // Construir consulta CORREGIDA
    $query = "
        SELECT 
            u.id,
            u.nombre,
            u.apellido,
            u.tipo,
            p.descripcion,
            p.especialidad_principal,
            p.tarifa_hora,
            p.disponibilidad,
            p.promedio_calificacion,
            p.total_trabajos,
            GROUP_CONCAT(DISTINCT c.nombre SEPARATOR ', ') as categorias
        FROM usuarios u
        INNER JOIN profecionales p ON u.id = p.usuario_id
        LEFT JOIN profecionales_categorias pc ON p.id = pc.profecional_id
        LEFT JOIN categorias c ON pc.categoria_id = c.id
        WHERE u.activo = 1 AND u.tipo = 'profecional'
    ";
    
    if (!empty($conditions)) {
        $query .= " AND " . implode(" AND ", $conditions);
    }
    
    $query .= " GROUP BY u.id, p.id ORDER BY p.promedio_calificacion DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $profesionales = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Mostrar algunos profesionales por defecto (los mejor calificados)
    $query_default = "
        SELECT 
            u.id,
            u.nombre,
            u.apellido,
            u.tipo,
            p.descripcion,
            p.especialidad_principal,
            p.tarifa_hora,
            p.disponibilidad,
            p.promedio_calificacion,
            p.total_trabajos,
            GROUP_CONCAT(DISTINCT c.nombre SEPARATOR ', ') as categorias
        FROM usuarios u
        INNER JOIN profecionales p ON u.id = p.usuario_id
        LEFT JOIN profecionales_categorias pc ON p.id = pc.profecional_id
        LEFT JOIN categorias c ON pc.categoria_id = c.id
        WHERE u.activo = 1 AND u.tipo = 'profecional'
        GROUP BY u.id, p.id 
        ORDER BY p.promedio_calificacion DESC 
        LIMIT 6
    ";
    
    $stmt_default = $db->prepare($query_default);
    $stmt_default->execute();
    $profesionales = $stmt_default->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Profesionales - TrabajoSoluciones</title>
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
    <link rel="stylesheet" href="../css/busqueda.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="../index.php">🏠 Inicio</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="chat.php">💬 Chat</a>
                    <span style="color: white; margin-left: 15px;">
                        Hola, <?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Usuario'); ?>
                    </span>
                <?php else: ?>
                    <a href="login.html">🔑 Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>🔍 Buscar Profesionales</h2>
        
        <!-- Formulario de búsqueda -->
        <div class="search-form">
            <form method="GET">
                <div class="form-row">
                    <div class="form-group">
                        <label for="categoria">Categoría:</label>
                        <select id="categoria" name="categoria" class="form-input">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>" 
                                    <?php echo ($filtros['categoria'] ?? '') == $categoria['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="especialidad">Especialidad o nombre:</label>
                        <input type="text" id="especialidad" name="especialidad" 
                               placeholder="Ej: electricista, plomero, construcción..." 
                               value="<?php echo htmlspecialchars($filtros['especialidad'] ?? ''); ?>"
                               class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="ubicacion">Ubicación:</label>
                        <input type="text" id="ubicacion" name="ubicacion" 
                               placeholder="Ciudad o zona (próximamente)"
                               value="<?php echo htmlspecialchars($filtros['ubicacion'] ?? ''); ?>"
                               class="form-input" disabled
                               title="Funcionalidad en desarrollo">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">🔍 Buscar Profesionales</button>
                    <a href="busqueda.php" class="btn-secondary">🔄 Limpiar filtros</a>
                </div>
            </form>
        </div>

        <!-- Resultados de búsqueda -->
        <div class="profesionales-list">
            <h3>
                <?php 
                if ($_GET && !empty($filtros)) {
                    echo count($profesionales) . " profesionales encontrados";
                } else {
                    echo "Profesionales Destacados";
                }
                ?>
            </h3>
            
            <?php if (!empty($profesionales)): ?>
                <div class="profesionales-grid">
                    <?php foreach ($profesionales as $profesional): ?>
                        <div class="profesional-card">
                            <div class="card-header">
                                <div class="avatar">
                                    <?php echo strtoupper(substr($profesional['nombre'], 0, 1) . substr($profesional['apellido'], 0, 1)); ?>
                                </div>
                                <div class="info">
                                    <h4><?php echo htmlspecialchars($profesional['nombre'] . ' ' . $profesional['apellido']); ?></h4>
                                    <p class="especialidad"><?php echo htmlspecialchars($profesional['especialidad_principal']); ?></p>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <p class="descripcion"><?php echo htmlspecialchars($profesional['descripcion'] ?? 'Profesional certificado'); ?></p>
                                
                                <div class="detalles">
                                    <div class="detalle-item">
                                        <span class="etiqueta">💰 Tarifa:</span>
                                        <span class="valor">$<?php echo $profesional['tarifa_hora']; ?>/hora</span>
                                    </div>
                                    <div class="detalle-item">
                                        <span class="etiqueta">⭐ Calificación:</span>
                                        <span class="valor">
                                            <?php if ($profesional['promedio_calificacion'] > 0): ?>
                                                <?php echo number_format($profesional['promedio_calificacion'], 1); ?>/5
                                            <?php else: ?>
                                                Sin calificaciones
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="detalle-item">
                                        <span class="etiqueta">🛠️ Trabajos:</span>
                                        <span class="valor"><?php echo $profesional['total_trabajos']; ?> completados</span>
                                    </div>
                                    <div class="detalle-item">
                                        <span class="etiqueta">📌 Categorías:</span>
                                        <span class="valor"><?php echo $profesional['categorias'] ?: 'General'; ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <div class="disponibilidad <?php echo $profesional['disponibilidad']; ?>">
                                    <?php 
                                    $disponibilidad_text = [
                                        'disponible' => '✅ Disponible',
                                        'ocupado' => '⏳ Ocupado',
                                        'no-disponible' => '❌ No disponible'
                                    ];
                                    echo $disponibilidad_text[$profesional['disponibilidad']] ?? '❓';
                                    ?>
                                </div>
                                
                                <div class="acciones">
                                    <a href="perfil_profesional.php?id=<?php echo $profesional['id']; ?>" 
                                       class="btn-primary btn-sm">👁️ Ver Perfil</a>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="chat.php?contacto_id=<?php echo $profesional['id']; ?>" 
                                           class="btn-success btn-sm">💬 Contactar</a>
                                    <?php else: ?>
                                        <a href="login.html" class="btn-success btn-sm">🔑 Contactar</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-resultados">
                    <div class="icono">🔍</div>
                    <h4>No se encontraron profesionales</h4>
                    <p>Intenta ajustar tus criterios de búsqueda</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>