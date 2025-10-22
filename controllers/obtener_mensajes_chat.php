<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

if (!isset($_GET['contacto_id'])) {
    echo json_encode(['error' => 'ID de contacto no especificado']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$contacto_id = intval($_GET['contacto_id']);

try {
    // Obtener mensajes entre usuarios
    $query = "
        SELECT m.*, 
               u.nombre, 
               u.apellido,
               CASE 
                   WHEN m.reminente_id = ? THEN 'yo' 
                   ELSE 'otro' 
               END as tipo
        FROM mensajes m
        JOIN usuarios u ON m.reminente_id = u.id
        WHERE (m.reminente_id = ? AND m.destinatario_id = ?) 
           OR (m.reminente_id = ? AND m.destinatario_id = ?)
        ORDER BY m.fecha_envio ASC
    ";
    
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id, $user_id, $contacto_id, $contacto_id, $user_id]);
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['mensajes' => $mensajes]);

} catch(PDOException $e) {
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}
?>