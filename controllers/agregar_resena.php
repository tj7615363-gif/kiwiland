<?php
// controllers/agregar_resena.php - VERSIÓN COMPLETA
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para dejar una reseña']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $cliente_id = $_SESSION['user_id'];
    $profesional_id = $_POST['profesional_id'];
    $puntuacion = intval($_POST['puntuacion']);
    $comentario = trim($_POST['comentario']);
    $proyecto_id = $_POST['proyecto_id'] ?? null;
    
    // Validaciones
    if (empty($profesional_id) || empty($puntuacion) || empty($comentario)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
        exit;
    }
    
    if ($puntuacion < 1 || $puntuacion > 5) {
        echo json_encode(['success' => false, 'message' => 'La puntuación debe ser entre 1 y 5']);
        exit;
    }
    
    try {
        // Verificar que el profesional existe
        $sql_verificar = "SELECT id FROM profecionales WHERE id = ?";
        $stmt_verificar = $pdo->prepare($sql_verificar);
        $stmt_verificar->execute([$profesional_id]);
        
        if ($stmt_verificar->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Profesional no encontrado']);
            exit;
        }
        
        // Insertar la reseña
        $sql_insertar = "INSERT INTO calificaciones (proyecto_id, cliente_id, profecional_id, puntuacion, comentario) 
                         VALUES (?, ?, ?, ?, ?)";
        $stmt_insertar = $pdo->prepare($sql_insertar);
        $stmt_insertar->execute([$proyecto_id, $cliente_id, $profesional_id, $puntuacion, $comentario]);
        
        // Actualizar estadísticas del profesional
        actualizarEstadisticasProfesional($pdo, $profesional_id);
        
        echo json_encode(['success' => true, 'message' => '✅ Reseña agregada exitosamente']);
        
    } catch (PDOException $e) {
        error_log("Error en agregar_resena: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error al guardar la reseña']);
    }
}

function actualizarEstadisticasProfesional($pdo, $profesional_id) {
    // Calcular nuevo promedio
    $sql_promedio = "SELECT AVG(puntuacion) as promedio FROM calificaciones WHERE profecional_id = ?";
    $stmt_promedio = $pdo->prepare($sql_promedio);
    $stmt_promedio->execute([$profesional_id]);
    $promedio = $stmt_promedio->fetch(PDO::FETCH_ASSOC)['promedio'];
    
    // Contar trabajos completados
    $sql_trabajos = "SELECT COUNT(*) as total FROM trabajos_completados WHERE profesional_id = ?";
    $stmt_trabajos = $pdo->prepare($sql_trabajos);
    $stmt_trabajos->execute([$profesional_id]);
    $total_trabajos = $stmt_trabajos->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Actualizar profesional
    $sql_actualizar = "UPDATE profecionales SET promedio_calificacion = ?, total_trabajos = ? WHERE id = ?";
    $stmt_actualizar = $pdo->prepare($sql_actualizar);
    $stmt_actualizar->execute([$promedio, $total_trabajos, $profesional_id]);
}
?>