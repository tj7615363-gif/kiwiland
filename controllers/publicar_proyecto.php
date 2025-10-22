<?php
// controllers/publicar_proyecto.php - VERSIÓN SIMPLE
session_start();
require_once '../config/database.php';

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    echo 'error:no_sesion';
    exit;
}

if ($_POST) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $cliente_id = $_SESSION['user_id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria_id'];
    $presupuesto = $_POST['presupuesto_estimado'];
    $ubicacion = $_POST['ubicacion'];
    
    try {
        $sql = "INSERT INTO proyectos (cliente_id, titulo, descripcion, categoria_id, presupuesto_estimado, ubicacion) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$cliente_id, $titulo, $descripcion, $categoria_id, $presupuesto, $ubicacion]);
        
        echo 'exito';
    } catch (PDOException $e) {
        echo 'error:bd';
    }
}
?>