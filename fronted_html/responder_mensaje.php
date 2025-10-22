
<?php 
include '../utils_fronted/Obtenerdatos_responder_mensaje.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="../css/mensajeria.css">
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="mensajes.php">← Volver a Mensajes</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2><?php echo $titulo_pagina; ?></h2>
        
        <div class="form-container">
            <form action="../controllers/enviar_mensaje.php" method="POST">
                <input type="hidden" name="destinatario_id" value="<?php echo $destinatario_id; ?>">
                
                <div class="form-group">
                    <label>Para:</label>
                    <input type="text" value="<?php echo htmlspecialchars($mensaje_original['nombre'] . ' ' . $mensaje_original['apellido']); ?>" disabled class="form-input">
                </div>
                
                <div class="form-group">
                    <label>Asunto:</label>
                    <input type="text" name="asunto" value="<?php echo htmlspecialchars($asunto); ?>" class="form-input" required>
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