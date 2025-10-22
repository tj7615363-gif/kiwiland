<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Obtener mensaje original
$mensaje_original = null;
if (isset($_GET['responder_a']) && is_numeric($_GET['responder_a'])) {
    $mensaje_id = intval($_GET['responder_a']);
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT m.*, u.nombre, u.apellido, u.id as usuario_id 
              FROM mensajes m 
              JOIN usuarios u ON m.reminente_id = u.id 
              WHERE m.id = ? AND m.destinatario_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$mensaje_id, $user_id]);
    $mensaje_original = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$mensaje_original) {
    header("Location: mensajes.php");
    exit();
}

// Definir variables para la vista
$titulo_pagina = "Responder Mensaje";
$destinatario_id = $mensaje_original['usuario_id'];
$asunto = "Re: " . $mensaje_original['asunto'];
?>