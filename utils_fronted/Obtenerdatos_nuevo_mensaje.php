<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Mostrar mensajes de error si existen
$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$database = new Database();
$db = $database->getConnection();

// Obtener usuarios
$query = "SELECT id, nombre, apellido, tipo FROM usuarios WHERE activo = 1 AND id != ? ORDER BY nombre";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>