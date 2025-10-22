<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

if ($_POST && isset($_POST['contacto_id'])) {
    $contacto_id = intval($_POST['contacto_id']);
    $user_id = $_SESSION['user_id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // VERSIÓN SIMPLE: Eliminar mensajes de la conversación
        // Esto elimina físicamente los mensajes de la base de datos
        $query = "DELETE FROM mensajes 
                  WHERE (reminente_id = ? AND destinatario_id = ?)
                     OR (reminente_id = ? AND destinatario_id = ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$user_id, $contacto_id, $contacto_id, $user_id]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Conversación eliminada correctamente'
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
}
?>