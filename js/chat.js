// Sistema de Chat - Versión Corregida para Envío de Mensajes
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Chat iniciado');
    
    // Configurar envío de mensajes
    const formMensaje = document.getElementById('form-mensaje-chat');
    if (formMensaje) {
        formMensaje.addEventListener('submit', function(e) {
            e.preventDefault();
            enviarMensajeDirecto();
        });
        console.log('✅ Formulario configurado');
    }

    // Cargar conversaciones
    if (document.getElementById('conversaciones-list')) {
        cargarConversaciones();
    }

    // Cargar mensajes si hay contacto
    const urlParams = new URLSearchParams(window.location.search);
    const contactoId = urlParams.get('contacto_id');
    if (contactoId && document.getElementById('mensajes-container')) {
        console.log('📥 Cargando mensajes para contacto:', contactoId);
        cargarMensajes(contactoId);
        
        // Configurar auto-recarga cada 5 segundos
        setInterval(() => {
            cargarMensajes(contactoId);
        }, 5000);
    }
});

// ENVÍO DIRECTO DE MENSAJES - MÉTODO SIMPLE
async function enviarMensajeDirecto() {
    console.log('📤 Intentando enviar mensaje...');
    
    const input = document.getElementById('input-mensaje');
    const mensaje = input.value.trim();
    
    // Obtener contacto de forma segura
    const contactoInput = document.getElementById('contacto-actual');
    if (!contactoInput) {
        alert('❌ Error: No se puede identificar el contacto');
        return;
    }
    
    const contactoId = contactoInput.value;
    console.log('👤 Contacto ID:', contactoId);
    console.log('💬 Mensaje:', mensaje);

    if (!mensaje) {
        alert('⚠️ Por favor escribe un mensaje');
        return;
    }

    // Deshabilitar botón
    const btnEnviar = document.getElementById('btn-send');
    const textoOriginal = btnEnviar.innerHTML;
    btnEnviar.disabled = true;
    btnEnviar.innerHTML = '⏳ Enviando...';

    try {
        // Envío SIMPLE usando FormData
        const formData = new FormData();
        formData.append('destinatario_id', contactoId);
        formData.append('mensaje', mensaje);

        console.log('📨 Enviando datos...');
        const response = await fetch('../controllers/enviar_mensaje_chat.php', {
            method: 'POST',
            body: formData
        });

        console.log('📩 Respuesta recibida');
        const data = await response.json();
        console.log('✅ Resultado:', data);

        if (data.success) {
            // Limpiar input
            input.value = '';
            
            // Recargar mensajes inmediatamente
            const urlParams = new URLSearchParams(window.location.search);
            const currentContactoId = urlParams.get('contacto_id');
            if (currentContactoId) {
                await cargarMensajes(currentContactoId);
            }
            
            console.log('🎉 Mensaje enviado correctamente');
        } else {
            throw new Error(data.message || 'Error desconocido');
        }

    } catch (error) {
        console.error('❌ Error enviando mensaje:', error);
        alert('❌ Error al enviar mensaje: ' + error.message);
    } finally {
        // Rehabilitar botón
        btnEnviar.disabled = false;
        btnEnviar.innerHTML = textoOriginal;
    }
}

// CARGA DE MENSAJES - MÉTODO SIMPLE
async function cargarMensajes(contactoId) {
    try {
        console.log('📥 Cargando mensajes...');
        const response = await fetch(`../controllers/obtener_mensajes_chat.php?contacto_id=${contactoId}`);
        
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        
        const data = await response.json();
        
        if (data.error) {
            console.error('❌ Error del servidor:', data.error);
            return;
        }

        mostrarMensajes(data.mensajes);
        
    } catch (error) {
        console.error('❌ Error cargando mensajes:', error);
    }
}

function mostrarMensajes(mensajes) {
    const container = document.getElementById('mensajes-container');
    if (!container) return;

    if (!mensajes || mensajes.length === 0) {
        container.innerHTML = `
            <div class="empty-chat">
                <div class="empty-icon">💬</div>
                <h3>No hay mensajes aún</h3>
                <p>Sé el primero en enviar un mensaje</p>
            </div>
        `;
        return;
    }

    container.innerHTML = mensajes.map(mensaje => `
        <div class="mensaje ${mensaje.tipo}">
            <div class="mensaje-contenido">
                <p>${mensaje.contenido}</p>
                <span class="hora">
                    ${formatearHora(mensaje.fecha_envio)}
                    ${mensaje.tipo === 'yo' ? '✓' : ''}
                </span>
            </div>
        </div>
    `).join('');

    // Scroll al final
    container.scrollTop = container.scrollHeight;
}

// CARGA DE CONVERSACIONES
async function cargarConversaciones() {
    try {
        const response = await fetch('../controllers/obtener_conversaciones.php');
        const data = await response.json();

        if (data.error) {
            document.getElementById('conversaciones-list').innerHTML = '<p>Error al cargar conversaciones</p>';
            return;
        }

        const container = document.getElementById('conversaciones-list');
        
        if (!data.conversaciones || data.conversaciones.length === 0) {
            container.innerHTML = `
                <div class="conversacion-vacia">
                    <p>No hay conversaciones</p>
                    <a href="nuevo_mensaje.php" class="btn-new-chat">Iniciar chat</a>
                </div>
            `;
            return;
        }

        container.innerHTML = data.conversaciones.map(conv => `
            <div class="conversacion-item" onclick="location.href='chat.php?contacto_id=${conv.usuario_id}'">
                <div class="conversacion-avatar">
                    ${conv.nombre.charAt(0)}${conv.apellido.charAt(0)}
                </div>
                <div class="conversacion-info">
                    <strong>${conv.nombre} ${conv.apellido}</strong>
                    <p class="ultimo-mensaje">${conv.ultimo_mensaje || 'Sin mensajes'}</p>
                    <small>${formatearHora(conv.ultima_fecha)}</small>
                </div>
            </div>
        `).join('');

    } catch (error) {
        console.error('Error:', error);
        document.getElementById('conversaciones-list').innerHTML = '<p>Error al cargar conversaciones</p>';
    }
}

// FUNCIONES UTILITARIAS
function formatearHora(fechaString) {
    if (!fechaString) return '';
    try {
        const fecha = new Date(fechaString);
        return fecha.toLocaleTimeString('es-ES', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    } catch (e) {
        return '';
    }
}

//no es funional         oboseva -😪