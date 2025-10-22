<?php
session_start();
require_once '../config/database.php'; // ← RUTA CORREGIDA

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $mensaje_id = intval($_POST['id']);
    $user_id = $_SESSION['user_id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Eliminar mensaje si pertenece al usuario
        $query = "DELETE FROM mensajes WHERE id = ? AND (reminente_id = ? OR destinatario_id = ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$mensaje_id, $user_id, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Mensaje eliminado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el mensaje']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
}
?>