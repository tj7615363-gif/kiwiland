<?php
// controllers/obtener_proyecto.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo 'error:no_sesion';
    exit;
}

if ($_GET && isset($_GET['id'])) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    $proyecto_id = $_GET['id'];
    
    try {
        // Verificar que el usuario es el propietario
        $sql = "SELECT p.* FROM proyectos p WHERE p.id = ? AND p.cliente_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$proyecto_id, $user_id]);
        
        $proyecto = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($proyecto) {
            echo json_encode($proyecto);
        } else {
            echo 'error:no_encontrado';
        }
    } catch (PDOException $e) {
        echo 'error:bd';
    }
} else {
    echo 'error:datos';
}
?>