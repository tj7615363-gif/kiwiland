// controllers/enviar_propuesta.php
<?php
session_start();
require_once '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profesional_id = $_SESSION['user_id'];
    $proyecto_id = $_POST['proyecto_id'];
    $precio_propuesto = $_POST['precio_propuesto'];
    $descripcion_propuesta = $_POST['descripcion_propuesta'];
    $tiempo_estimado = $_POST['tiempo_estimado'];
    
    try {
        // Verificar si ya existe una propuesta
        $check_sql = "SELECT id FROM propuesta WHERE proyecto_id = ? AND profecional_id = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$proyecto_id, $profesional_id]);
        
        if ($check_stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Ya has enviado una propuesta para este proyecto']);
        } else {
            $sql = "INSERT INTO propuesta (proyecto_id, profecional_id, precio_propuesto, descripcion_propuesta, tiempo_estimado) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$proyecto_id, $profesional_id, $precio_propuesto, $descripcion_propuesta, $tiempo_estimado]);
            
            echo json_encode(['success' => true, 'message' => 'Propuesta enviada exitosamente']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al enviar propuesta: ' . $e->getMessage()]);
    }
}
?>