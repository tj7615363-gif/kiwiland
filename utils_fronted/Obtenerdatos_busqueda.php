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