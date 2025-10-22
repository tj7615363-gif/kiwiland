<?php 
include '../utils_fronted/Obtenerdatos_nuevo_mensaje.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Mensaje - TrabajoSoluciones</title>
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
    <link rel="stylesheet" href="../css/nuevo_mensaje.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="chat.php">← Volver al Chat</a>
                <a href="../index.php">🏠 Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>💬 Nuevo Mensaje</h2>
        
        <?php if ($error): ?>
            <div class="alert error">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <!-- FORMULARIO CON AJAX - Redirige al chat después de enviar -->
            <form id="form-nuevo-mensaje">
                <div class="form-group">
                    <label for="destinatario">Selecciona un contacto:</label>
                    <select name="destinatario_id" id="destinatario" required class="form-input">
                        <option value="">-- Selecciona un usuario --</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?php echo $usuario['id']; ?>">
                                <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido'] . ' - ' . $usuario['tipo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="mensaje">Tu mensaje:</label>
                    <textarea 
                        name="mensaje" 
                        id="mensaje" 
                        placeholder="Escribe tu mensaje aquí..." 
                        class="form-input" 
                        required
                    ></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn primary" id="btn-enviar">
                        📤 Enviar Mensaje
                    </button>
                    <a href="chat.php" class="btn secondary">❌ Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript para manejar el envío -->
    <script src="../js/nuevo_mensaje_maneja_envio.js"></script>
</body>
</html>