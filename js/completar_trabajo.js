 document.getElementById('formCompletarTrabajo').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const mensajeDiv = document.getElementById('mensaje');
            
            fetch('../controllers/marcar_trabajo_completado.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mensajeDiv.innerHTML = `<div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;">✅ ${data.message}</div>`;
                    this.reset();
                } else {
                    mensajeDiv.innerHTML = `<div style="color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px;">❌ ${data.message}</div>`;
                }
            })
            .catch(error => {
                mensajeDiv.innerHTML = `<div style="color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px;">❌ Error de conexión</div>`;
            });
        });