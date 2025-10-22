<?php
// controllers/marcar_trabajo_completado.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_POST && isset($_POST['proyecto_id']) && isset($_POST['profesional_id'])) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $proyecto_id = $_POST['proyecto_id'];
    $profesional_id = $_POST['profesional_id'];
    $cliente_id = $_SESSION['user_id'];
    
    try {
        // Verificar que el proyecto existe y pertenece al cliente
        $sql_verificar = "SELECT id FROM proyectos WHERE id = ? AND cliente_id = ?";
        $stmt_verificar = $pdo->prepare($sql_verificar);
        $stmt_verificar->execute([$proyecto_id, $cliente_id]);
        
        if ($stmt_verificar->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Proyecto no encontrado']);
            exit;
        }
        
        // Marcar como completado
        $sql_completar = "INSERT INTO trabajos_completados (proyecto_id, profesional_id, cliente_id) VALUES (?, ?, ?)";
        $stmt_completar = $pdo->prepare($sql_completar);
        $stmt_completar->execute([$proyecto_id, $profesional_id, $cliente_id]);
        
        // Actualizar estadísticas
        actualizarEstadisticasProfesional($pdo, $profesional_id);
        
        echo json_encode(['success' => true, 'message' => '✅ Trabajo marcado como completado']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al completar el trabajo']);
    }
}

function actualizarEstadisticasProfesional($pdo, $profesional_id) {
    $sql_trabajos = "SELECT COUNT(*) as total FROM trabajos_completados WHERE profesional_id = ?";
    $stmt_trabajos = $pdo->prepare($sql_trabajos);
    $stmt_trabajos->execute([$profesional_id]);
    $total_trabajos = $stmt_trabajos->fetch(PDO::FETCH_ASSOC)['total'];
    
    $sql_actualizar = "UPDATE profecionales SET total_trabajos = ? WHERE id = ?";
    $stmt_actualizar = $pdo->prepare($sql_actualizar);
    $stmt_actualizar->execute([$total_trabajos, $profesional_id]);
}
?>