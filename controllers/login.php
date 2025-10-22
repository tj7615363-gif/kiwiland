<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Validar campos
    if (empty($email) || empty($password)) {
        die("❌ Por favor, completa todos los campos");
    }
    
    // Conectar a la base de datos
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Buscar usuario por email
        $query = "SELECT id, email, password_hash, nombre, apellido, tipo FROM usuarios WHERE email = ? AND activo = 1";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar contraseña
            if (password_verify($password, $user['password_hash'])) {
                // Login exitoso - guardar en sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_nombre'] = $user['nombre'];
                $_SESSION['user_apellido'] = $user['apellido'];
                $_SESSION['user_tipo'] = $user['tipo'];
                
                // Redirigir directamente al inicio
                header("Location: ../index.php");
                exit();
                
            } else {
                echo "❌ Contraseña incorrecta. <a href='../fronted_html/login.html'>Volver a intentar</a>";
            }
        } else {
            echo "❌ Usuario no encontrado. <a href='../fronted_html/register.html'>Regístrate aquí</a>";
        }
        
    } catch(PDOException $e) {
        echo "❌ Error en el login: " . $e->getMessage();
    }
} else {
    echo "❌ Método no permitido";
}
?>