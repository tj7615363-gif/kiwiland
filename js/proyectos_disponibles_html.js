// Cargar proyectos al iniciar
        cargarProyectos();
        
        function cargarProyectos() {
            fetch('../controllers/obtener_proyectos.php')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('projectsList').innerHTML = html;
                })
                .catch(error => {
                    document.getElementById('projectsList').innerHTML = 'Error al cargar proyectos';
                });
        }
        
        function enviarPropuesta(proyectoId) {
            alert('📨 Funcionalidad de enviar propuesta para el proyecto: ' + proyectoId);
        }
        
        function editarProyecto(proyectoId) {
            window.location.href = 'editar_proyecto.html?id=' + proyectoId;
        }
        
        function eliminarProyecto(proyectoId) {
            if (confirm('¿Estás seguro de que quieres eliminar este proyecto?')) {
                const formData = new FormData();
                formData.append('proyecto_id', proyectoId);
                
                fetch('../controllers/eliminar_proyecto.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(resultado => {
                    if (resultado === 'exito') {
                        alert('✅ Proyecto eliminado correctamente');
                        cargarProyectos(); // Recargar la lista
                    } else {
                        alert('❌ Error al eliminar el proyecto');
                    }
                })
                .catch(error => {
                    alert('❌ Error de conexión');
                });
            }
        }