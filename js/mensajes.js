// Funciones para el sistema de mensajes
function eliminarMensaje(mensajeId) {
    if (!confirm('¿Estás seguro de que quieres eliminar este mensaje?')) {
        return;
    }

    // Mostrar loading
    const mensajeElement = document.getElementById(`mensaje-${mensajeId}`);
    const originalContent = mensajeElement.innerHTML;
    mensajeElement.innerHTML = '<p>Eliminando...</p>';

    // RUTA CORREGIDA: eliminar_mensaje.php está en controllers (al mismo nivel)
    fetch('../controllers/eliminar_mensaje.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${mensajeId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Eliminar el elemento del DOM
            mensajeElement.remove();
            mostrarMensaje(data.message, 'success');
        } else {
            // Restaurar contenido original
            mensajeElement.innerHTML = originalContent;
            mostrarMensaje(data.message, 'error');
        }
    })
    .catch(error => {
        // Restaurar contenido original en caso de error
        mensajeElement.innerHTML = originalContent;
        mostrarMensaje('Error de conexión', 'error');
        console.error('Error:', error);
    });
}

function mostrarMensaje(mensaje, tipo) {
    const alertDiv = document.getElementById('message-alert');
    alertDiv.textContent = mensaje;
    alertDiv.className = `alert ${tipo}`;
    alertDiv.style.display = 'block';
    
    // Ocultar mensaje después de 5 segundos
    setTimeout(() => {
        alertDiv.style.display = 'none';
    }, 5000);
}

// Mostrar mensajes de PHP si existen
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const error = urlParams.get('error');
    
    if (success) {
        mostrarMensaje(success, 'success');
    }
    
    if (error) {
        mostrarMensaje(error, 'error');
    }
});