document.getElementById('form-nuevo-mensaje').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btnEnviar = document.getElementById('btn-enviar');
            const destinatarioId = document.getElementById('destinatario').value;
            const mensaje = document.getElementById('mensaje').value.trim();
            
            if (!destinatarioId || !mensaje) {
                alert('⚠️ Por favor completa todos los campos');
                return;
            }
            
            // Deshabilitar botón
            btnEnviar.disabled = true;
            btnEnviar.textContent = 'Enviando...';
            
            try {
                const formData = new FormData();
                formData.append('destinatario_id', destinatarioId);
                formData.append('mensaje', mensaje);
                
                const response = await fetch('../controllers/enviar_mensaje_chat.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // ✅ Redirigir directamente al chat con el contacto
                    window.location.href = `chat.php?contacto_id=${destinatarioId}`;
                } else {
                    alert('❌ Error: ' + data.message);
                    btnEnviar.disabled = false;
                    btnEnviar.textContent = '📤 Enviar Mensaje';
                }
                
            } catch (error) {
                console.error('Error:', error);
                alert('❌ Error de conexión');
                btnEnviar.disabled = false;
                btnEnviar.textContent = '📤 Enviar Mensaje';
            }
        });