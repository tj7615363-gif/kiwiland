<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

try {
    // CONSULTA SIMPLIFICADA - Solo busca conversaciones activas
    $query = "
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
    
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
    $conversaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['conversaciones' => $conversaciones]);

} catch(PDOException $e) {
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}
?>