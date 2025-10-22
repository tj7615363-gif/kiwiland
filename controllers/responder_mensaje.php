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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responder Mensaje</title>
    <link rel="stylesheet" href="../css/mensajeria.css">
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="mensajes.php">← Volver</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Responder Mensaje</h2>
        
        <div class="form-container">
            <!-- RUTA CORREGIDA: enviar_mensaje.php está en controllers (al mismo nivel) -->
            <form action="../controllers/enviar_mensaje.php" method="POST">
                <input type="hidden" name="destinatario_id" value="<?php echo $mensaje_original['usuario_id']; ?>">
                
                <div class="form-group">
                    <label>Para:</label>
                    <input type="text" value="<?php echo htmlspecialchars($mensaje_original['nombre'] . ' ' . $mensaje_original['apellido']); ?>" disabled class="form-input">
                </div>
                
                <div class="form-group">
                    <label>Asunto:</label>
                    <input type="text" name="asunto" value="Re: <?php echo htmlspecialchars($mensaje_original['asunto']); ?>" class="form-input" required>
                </div>
                
                <div class="mensaje-original">
                    <h4>Mensaje original:</h4>
                    <p><strong>De:</strong> <?php echo htmlspecialchars($mensaje_original['nombre'] . ' ' . $mensaje_original['apellido']); ?></p>
                    <p><strong>Fecha:</strong> <?php echo htmlspecialchars($mensaje_original['fecha_envio']); ?></p>
                    <p><strong>Mensaje:</strong> <?php echo htmlspecialchars($mensaje_original['contenido']); ?></p>
                </div>
                
                <div class="form-group">
                    <label>Tu respuesta:</label>
                    <textarea name="mensaje" rows="5" placeholder="Escribe tu respuesta..." class="form-input" required></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn primary">Enviar Respuesta</button>
                    <a href="mensajes.php" class="btn secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>