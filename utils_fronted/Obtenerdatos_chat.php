<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Obtener usuario actual
$query_user = "SELECT id, nombre, apellido FROM usuarios WHERE id = ?";
$stmt_user = $db->prepare($query_user);
$stmt_user->execute([$_SESSION['user_id']]);
$usuario_actual = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Obtener contacto si existe
$contacto_info = null;
if (isset($_GET['contacto_id']) && is_numeric($_GET['contacto_id'])) {
    $contacto_id = intval($_GET['contacto_id']);
    $query_contacto = "SELECT id, nombre, apellido, tipo FROM usuarios WHERE id = ? AND activo = 1";
    $stmt_contacto = $db->prepare($query_contacto);
    $stmt_contacto->execute([$contacto_id]);
    $contacto_info = $stmt_contacto->fetch(PDO::FETCH_ASSOC);
}

// Obtener conversaciones (CONSULTA SIMPLIFICADA Y FUNCIONAL)
$conversaciones = [];
try {
    $query_conv = "
        SELECT DISTINCT 
            u.id as usuario_id,
            u.nombre, 
            u.apellido, 
            u.tipo,
            (SELECT contenido FROM mensajes m
             WHERE (m.reminente_id = u.id AND m.destinatario_id = ?) 
                OR (m.reminente_id = ? AND m.destinatario_id = u.id)
             ORDER BY m.fecha_envio DESC LIMIT 1) as ultimo_mensaje,
            (SELECT fecha_envio FROM mensajes m
             WHERE (m.reminente_id = u.id AND m.destinatario_id = ?) 
                OR (m.reminente_id = ? AND m.destinatario_id = u.id)
             ORDER BY m.fecha_envio DESC LIMIT 1) as ultima_fecha
        FROM usuarios u
        INNER JOIN mensajes m ON (
            (m.reminente_id = u.id AND m.destinatario_id = ?) 
            OR (m.reminente_id = ? AND m.destinatario_id = u.id)
        )
        WHERE u.id != ? AND u.activo = 1
        GROUP BY u.id, u.nombre, u.apellido, u.tipo
        ORDER BY ultima_fecha DESC
    ";
    
    $stmt_conv = $db->prepare($query_conv);
    $stmt_conv->execute([
        $_SESSION['user_id'], $_SESSION['user_id'], 
        $_SESSION['user_id'], $_SESSION['user_id'],
        $_SESSION['user_id'], $_SESSION['user_id'],
        $_SESSION['user_id']
    ]);
    $conversaciones = $stmt_conv->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si hay error, mostrar mensaje en consola pero continuar
    error_log("Error cargando conversaciones: " . $e->getMessage());
    $conversaciones = [];
}
?>