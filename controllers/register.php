<?php
// Incluir la conexión a la base de datos
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir datos del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $telefono = $_POST['telefono'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $tipo = $_POST['tipo'];
    
    // Validaciones básicas
    if (empty($nombre) || empty($apellido) || empty($email) || empty($password) || empty($tipo)) {
        die("❌ Por favor, completa todos los campos requeridos");
    }
    
    if ($password !== $confirm_password) {
        die("❌ Las contraseñas no coinciden");
    }
    
    if (strlen($password) < 6) {
        die("❌ La contraseña debe tener al menos 6 caracteres");
    }
    
    // Conectar a la base de datos
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        // Verificar si el email ya existe
        $query = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            die("❌ Este email ya está registrado");
        }
        
        // Hash de la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insertar nuevo usuario
        $query = "INSERT INTO usuarios (email, password_hash, nombre, apellido, telefono, fecha_nacimiento, tipo) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($query);
        $stmt->execute([$email, $password_hash, $nombre, $apellido, $telefono, $fecha_nacimiento, $tipo]);
        
        // MENSAJE SIMPLE CON ENLACE CORRECTO
        echo "✅ ¡Registro exitoso! Usuario creado correctamente";
        echo "<br><br>";
        echo "<a href='../fronted_html/login.html' style='color: blue; text-decoration: underline;'>Haz clic aquí para ir al Login</a>";
        
    } catch(PDOException $e) {
        echo "❌ Error al registrar: " . $e->getMessage();
    }
} else {
    echo "❌ Método no permitido";
}
?>