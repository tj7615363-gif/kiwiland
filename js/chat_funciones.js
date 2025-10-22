        // Sistema de Chat Simple y Funcional
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Chat iniciado');
            
            // 1. Configurar envío de mensajes
            const formMensaje = document.getElementById('form-mensaje-chat');
            if (formMensaje) {
                formMensaje.addEventListener('submit', function(e) {
                    e.preventDefault();
                    enviarMensajeDirecto();
                });
                console.log('✅ Formulario configurado');
            }

            // 2. Cargar mensajes si hay contacto
            const urlParams = new URLSearchParams(window.location.search);
            const contactoId = urlParams.get('contacto_id');
            if (contactoId && document.getElementById('mensajes-container')) {
                console.log('📥 Cargando mensajes para contacto:', contactoId);
                cargarMensajes(contactoId);
                
                // Auto-recarga cada 3 segundos
                setInterval(() => {
                    cargarMensajes(contactoId);
                }, 3000);
            }
        });

        // FUNCIÓN PARA ELIMINAR CONVERSACIÓN
        async function eliminarConversacion(contactoId, contactoNombre) {
            if (!confirm(`¿Estás seguro de que quieres eliminar la conversación con ${contactoNombre}?`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('contacto_id', contactoId);

                const response = await fetch('../controllers/eliminar_conversacion.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('✅ ' + data.message);
                    // Recargar la página para actualizar la lista
                    window.location.href = 'chat.php';
                } else {
                    alert('❌ Error: ' + data.message);
                }
            } catch (error) {
                console.error('❌ Error:', error);
                alert('❌ Error de conexión');
            }
        }

        // FUNCIÓN PARA ENVIAR MENSAJES
        async function enviarMensajeDirecto() {
            console.log('📤 Intentando enviar mensaje...');
            
            const input = document.getElementById('input-mensaje');
            const mensaje = input.value.trim();
            const contactoId = document.getElementById('contacto-actual').value;

            if (!mensaje) {
                alert('⚠️ Por favor escribe un mensaje');
                return;
            }

            const btnEnviar = document.getElementById('btn-send');
            btnEnviar.disabled = true;
            btnEnviar.textContent = 'Enviando...';

            try {
                const formData = new FormData();
                formData.append('destinatario_id', contactoId);
                formData.append('mensaje', mensaje);

                const response = await fetch('../controllers/enviar_mensaje_chat.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                console.log('✅ Respuesta:', data);

                if (data.success) {
                    input.value = '';
                    // Recargar mensajes
                    cargarMensajes(contactoId);
                } else {
                    alert('❌ Error: ' + data.message);
                }

            } catch (error) {
                console.error('❌ Error:', error);
                alert('❌ Error de conexión');
            } finally {
                btnEnviar.disabled = false;
                btnEnviar.textContent = 'Enviar';
            }
        }

        // FUNCIÓN PARA CARGAR MENSAJES
        async function cargarMensajes(contactoId) {
            try {
                const response = await fetch(`../controllers/obtener_mensajes_chat.php?contacto_id=${contactoId}`);
                const data = await response.json();

                if (data.error) {
                    document.getElementById('mensajes-container').innerHTML = '<p>Error al cargar mensajes</p>';
                    return;
                }

                mostrarMensajes(data.mensajes);
                
            } catch (error) {
                console.error('❌ Error:', error);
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