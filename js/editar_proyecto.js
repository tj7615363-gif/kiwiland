  // Obtener ID del proyecto de la URL
        const urlParams = new URLSearchParams(window.location.search);
        const proyectoId = urlParams.get('id');
        
        if (!proyectoId) {
            alert('Error: No se especificó el proyecto a editar');
            window.location.href = 'proyectos_disponibles.html';
        } else {
            // Cargar datos del proyecto
            cargarProyecto(proyectoId);
        }
        
        function cargarProyecto(id) {
            fetch(`../controllers/obtener_proyecto.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    if (data.startsWith('error')) {
                        alert('Error al cargar el proyecto');
                        window.location.href = 'proyectos_disponibles.html';
                    } else {
                        const proyecto = JSON.parse(data);
                        document.getElementById('proyecto_id').value = proyecto.id;
                        document.getElementById('titulo').value = proyecto.titulo;
                        document.getElementById('descripcion').value = proyecto.descripcion;
                        document.getElementById('categoria_id').value = proyecto.categoria_id;
                        document.getElementById('presupuesto_estimado').value = proyecto.presupuesto_estimado;
                        document.getElementById('ubicacion').value = proyecto.ubicacion;
                    }
                })
                .catch(error => {
                    alert('Error de conexión');
                });
        }
        
        // Manejar envío del formulario
        document.getElementById('formEditarProyecto').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('../controllers/actualizar_proyecto.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(resultado => {
                if (resultado === 'exito') {
                    alert('✅ Proyecto actualizado correctamente');
                    window.location.href = 'proyectos_disponibles.html';
                } else {
                    alert('❌ Error al actualizar el proyecto');
                }
            })
            .catch(error => {
                alert('❌ Error de conexión');
            });
        });