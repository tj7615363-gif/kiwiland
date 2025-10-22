<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    die("❌ Debes iniciar sesión");
}

if (isset($_GET['id'])) {
    $mensaje_id = $_GET['id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Marcar mensaje como leído
        $query = "UPDATE mensajes SET leido = 1 WHERE id = ? AND destinatario_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$mensaje_id, $_SESSION['user_id']]);
        
        echo "OK"; // Solo respuesta simple para AJAX
        
    } catch(PDOException $e) {
        echo "ERROR: " . $e->getMessage();
    }
} else {
    echo "ERROR: ID no especificado";
}
?>