<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

if ($_POST && isset($_POST['destinatario_id']) && isset($_POST['mensaje'])) {
    $destinatario_id = intval($_POST['destinatario_id']);
    $mensaje = trim($_POST['mensaje']);
    $reminente_id = $_SESSION['user_id'];
    
    // Validaciones básicas
    if (empty($mensaje)) {
        echo json_encode(['success' => false, 'message' => 'El mensaje no puede estar vacío']);
        exit();
    }
    
    if ($destinatario_id == $reminente_id) {
        echo json_encode(['success' => false, 'message' => 'No puedes enviarte mensajes a ti mismo']);
        exit();
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Verificar que el destinatario existe
        $query_check = "SELECT id FROM usuarios WHERE id = ? AND activo = 1";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$destinatario_id]);
        
        if (!$stmt_check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'El usuario destinatario no existe']);
            exit();
        }
        
        // Generar ID de conversación
        $users = [$reminente_id, $destinatario_id];
        sort($users);
        $conversacion_id = 'chat_' . implode('_', $users);
        
        // Insertar mensaje
        $query = "INSERT INTO mensajes (conversacion_id, reminente_id, destinatario_id, asunto, contenido) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($query);
        $result = $stmt->execute([$conversacion_id, $reminente_id, $destinatario_id, 'Chat', $mensaje]);
        
        if ($result) {
            // SIEMPRE devolver JSON para el chat
            echo json_encode([
                'success' => true, 
                'message' => 'Mensaje enviado correctamente',
                'mensaje_id' => $db->lastInsertId()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar el mensaje']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
}
?>