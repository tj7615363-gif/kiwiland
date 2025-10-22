<?php 
include '../utils_fronted/Obtenerdatos_chat.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - TrabajoSoluciones</title>
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
    <link rel="stylesheet" href="../css/chat_soluciones.css">

</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="../index.php">🏠 Inicio</a>
                <a href="nuevo_mensaje.php">💬 Nuevo Mensaje</a>
                <span style="color: white; margin-left: 15px;">
                    Hola, <?php echo htmlspecialchars($usuario_actual['nombre']); ?>
                </span>
            </div>
        </div>
    </nav>

    <div class="chat-container">
        <!-- Lista de conversaciones -->
        <div class="conversaciones-list">
            <div class="chat-header">
                <h3>💬 Mensajes</h3>
                <a href="nuevo_mensaje.php" class="btn-new-chat">+ Nuevo Chat</a>
            </div>
            
            <div class="conversaciones" id="conversaciones-list">
                <?php if (!empty($conversaciones)): ?>
                    <?php foreach ($conversaciones as $conv): ?>
                        <div class="conversacion-item" onclick="location.href='chat.php?contacto_id=<?php echo $conv['usuario_id']; ?>'">
                            <div class="conversacion-avatar">
                                <?php echo strtoupper(substr($conv['nombre'], 0, 1) . substr($conv['apellido'], 0, 1)); ?>
                            </div>
                            <div class="conversacion-info">
                                <strong><?php echo htmlspecialchars($conv['nombre'] . ' ' . $conv['apellido']); ?></strong>
                                <p class="ultimo-mensaje">
                                    <?php 
                                    $ultimo_msg = $conv['ultimo_mensaje'] ?: 'Sin mensajes';
                                    echo htmlspecialchars(mb_substr($ultimo_msg, 0, 30) . (strlen($ultimo_msg) > 30 ? '...' : ''));
                                    ?>
                                </p>
                                <small>
                                    <?php 
                                    if ($conv['ultima_fecha']) {
                                        $fecha = new DateTime($conv['ultima_fecha']);
                                        echo $fecha->format('H:i');
                                    } else {
                                        echo '--:--';
                                    }
                                    ?>
                                </small>
                            </div>
                            <div class="conversacion-actions">
                                <button class="btn-eliminar" 
                                        onclick="event.stopPropagation(); eliminarConversacion(<?php echo $conv['usuario_id']; ?>, '<?php echo htmlspecialchars($conv['nombre']); ?>')"
                                        title="Eliminar conversación">
                                    🗑️
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="conversacion-vacia">
                        <p>No hay conversaciones</p>
                        <p><small>Inicia un chat desde "Nuevo Mensaje"</small></p>
                        <a href="nuevo_mensaje.php" class="btn-new-chat">Iniciar primer chat</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Área de chat principal -->
        <div class="chat-area">
            <?php if ($contacto_info): ?>
                <!-- Chat activo -->
                <div class="chat-active-header">
                    <div>
                        <h3>Chat con <?php echo htmlspecialchars($contacto_info['nombre'] . ' ' . $contacto_info['apellido']); ?></h3>
                        <p><?php echo htmlspecialchars($contacto_info['tipo']); ?></p>
                    </div>
                    <div class="chat-actions">
                        <button class="btn-action" 
                                onclick="eliminarConversacion(<?php echo $contacto_info['id']; ?>, '<?php echo htmlspecialchars($contacto_info['nombre']); ?>')"
                                title="Eliminar conversación">
                            🗑️
                        </button>
                    </div>
                </div>

                <div class="chat-messages" id="mensajes-container">
                    <div class="loading">Cargando mensajes...</div>
                </div>

                <div class="chat-form">
                    <form id="form-mensaje-chat">
                        <input type="hidden" id="contacto-actual" value="<?php echo $contacto_info['id']; ?>">
                        <div class="message-input-container">
                            <textarea 
                                name="mensaje" 
                                id="input-mensaje" 
                                placeholder="Escribe tu mensaje..." 
                                rows="2" 
                                required
                            ></textarea>
                            <button type="submit" id="btn-send" class="btn-send">
                                Enviar
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <!-- Vista de bienvenida -->
                <div class="chat-welcome">
                    <div class="welcome-content">
                        <div class="welcome-icon">💬</div>
                        <h2>Sistema de Mensajería</h2>
                        <p>Selecciona una conversación o inicia un nuevo chat</p>
                        <a href="nuevo_mensaje.php" class="btn-start-chat">Iniciar nuevo chat</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="../js/chat_funciones.js"></script>
</body>
</html>