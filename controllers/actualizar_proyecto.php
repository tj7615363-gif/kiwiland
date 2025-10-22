<?php
// controllers/actualizar_proyecto.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo 'error:no_sesion';
    exit;
}

if ($_POST && isset($_POST['proyecto_id'])) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    $proyecto_id = $_POST['proyecto_id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria_id'];
    $presupuesto = $_POST['presupuesto_estimado'];
    $ubicacion = $_POST['ubicacion'];
    
    try {
        // Verificar que el usuario es el propietario
        $sql_verificar = "SELECT id FROM proyectos WHERE id = ? AND cliente_id = ?";
        $stmt_verificar = $pdo->prepare($sql_verificar);
        $stmt_verificar->execute([$proyecto_id, $user_id]);
        
        if ($stmt_verificar->rowCount() > 0) {
            // Actualizar el proyecto
            $sql_actualizar = "UPDATE proyectos SET titulo = ?, descripcion = ?, categoria_id = ?, presupuesto_estimado = ?, ubicacion = ? WHERE id = ?";
            $stmt_actualizar = $pdo->prepare($sql_actualizar);
            $stmt_actualizar->execute([$titulo, $descripcion, $categoria_id, $presupuesto, $ubicacion, $proyecto_id]);
            
            echo 'exito';
        } else {
            echo 'error:no_autorizado';
        }
    } catch (PDOException $e) {
        echo 'error:bd';
    }
} else {
    echo 'error:datos';
}
?>