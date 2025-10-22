<?php
// utils_fronted/obtenerdatos_perfilprofecional.php - ACTUALIZADO
session_start();
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: busqueda.php");
    exit();
}

$profesional_id = intval($_GET['id']);
$database = new Database();
$db = $database->getConnection();

// Obtener información del profesional
$query_profesional = "
    SELECT 
        u.id,
        u.nombre,
        u.apellido,
        u.email,
        u.telefono,
        u.fecha_nacimiento,
        u.tipo,
        p.descripcion,
        p.experiencia,
        p.especialidad_principal,
        p.tarifa_hora,
        p.disponibilidad,
        p.documentacion_verificada,
        p.antecedentes_verificados,
        p.promedio_calificacion,
        p.total_trabajos,
        GROUP_CONCAT(DISTINCT c.nombre SEPARATOR ', ') as categorias
    FROM usuarios u
    INNER JOIN profecionales p ON u.id = p.usuario_id
    LEFT JOIN profecionales_categorias pc ON p.id = pc.profecional_id
    LEFT JOIN categorias c ON pc.categoria_id = c.id
    WHERE u.id = ? AND u.activo = 1 AND u.tipo = 'profecional'
    GROUP BY u.id, p.id
";

$stmt_profesional = $db->prepare($query_profesional);
$stmt_profesional->execute([$profesional_id]);
$profesional = $stmt_profesional->fetch(PDO::FETCH_ASSOC);

if (!$profesional) {
    header("Location: busqueda.php");
    exit();
}

// Obtener portfolio del profesional
$query_portfolio = "
    SELECT id, titulo, descripcion, imagen_url, fecha_trabajo 
    FROM portaflio 
    WHERE profecional_id = ? 
    ORDER BY fecha_trabajo DESC 
    LIMIT 6
";
$stmt_portfolio = $db->prepare($query_portfolio);
$stmt_portfolio->execute([$profesional_id]);
$portfolio = $stmt_portfolio->fetchAll(PDO::FETCH_ASSOC);

// Obtener reseñas recientes con información del cliente
$query_resenas = "
    SELECT 
        c.puntuacion, 
        c.comentario, 
        c.fecha_calificacion, 
        u.nombre, 
        u.apellido,
        p.titulo as proyecto_titulo
    FROM calificaciones c
    INNER JOIN usuarios u ON c.cliente_id = u.id
    LEFT JOIN proyectos p ON c.proyecto_id = p.id
    WHERE c.profecional_id = ?
    ORDER BY c.fecha_calificacion DESC
    LIMIT 10
";
$stmt_resenas = $db->prepare($query_resenas);
$stmt_resenas->execute([$profesional_id]);
$resenas = $stmt_resenas->fetchAll(PDO::FETCH_ASSOC);

// Obtener trabajos recientes completados
$query_trabajos = "
    SELECT 
        tc.fecha_completado,
        p.titulo as proyecto_titulo,
        p.descripcion,
        u.nombre as cliente_nombre,
        u.apellido as cliente_apellido
    FROM trabajos_completados tc
    INNER JOIN proyectos p ON tc.proyecto_id = p.id
    INNER JOIN usuarios u ON tc.cliente_id = u.id
    WHERE tc.profesional_id = ?
    ORDER BY tc.fecha_completado DESC
    LIMIT 5
";
$stmt_trabajos = $db->prepare($query_trabajos);
$stmt_trabajos->execute([$profesional_id]);
$trabajos_recientes = $stmt_trabajos->fetchAll(PDO::FETCH_ASSOC);
?>