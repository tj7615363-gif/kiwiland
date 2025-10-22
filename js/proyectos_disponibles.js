// js/proyectos_disponibles.js - VERSIÓN CORREGIDA
document.addEventListener('DOMContentLoaded', function() {
    cargarProyectos();
});

async function cargarProyectos() {
    const projectsList = document.getElementById('projectsList');
    projectsList.innerHTML = '<div class="loading">🔄 Cargando proyectos...</div>';
    
    try {
        const response = await fetch('../controllers/obtener_proyectos.php');
        
        // Verificar si es JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('El servidor no devolvió JSON');
        }
        
        const data = await response.json();
        
        if (data.success) {
            mostrarProyectos(data.proyectos);
        } else {
            projectsList.innerHTML = `
                <div style="color: red; padding: 20px; text-align: center;">
                    ❌ Error: ${data.message || 'Error al cargar proyectos'}
                </div>
            `;
        }
    } catch (error) {
        console.error('Error:', error);
        projectsList.innerHTML = `
            <div style="color: red; padding: 20px; text-align: center;">
                ❌ Error de conexión: ${error.message}
            </div>
        `;
    }
}

function mostrarProyectos(proyectos) {
    const container = document.getElementById('projectsList');
    
    if (!proyectos || proyectos.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #666;">
                📭 No hay proyectos disponibles en este momento.
            </div>
        `;
        return;
    }
    
    container.innerHTML = proyectos.map(proyecto => `
        <div class="project-card">
            <h3>${proyecto.titulo}</h3>
            <p><strong>📁 Categoría:</strong> ${proyecto.categoria_nombre}</p>
            <p><strong>📝 Descripción:</strong> ${proyecto.descripcion}</p>
            <p><strong>💰 Presupuesto:</strong> $${proyecto.presupuesto_estimado}</p>
            <p><strong>📍 Ubicación:</strong> ${proyecto.ubicacion}</p>
            <p><strong>👤 Publicado por:</strong> ${proyecto.cliente_nombre}</p>
            <p><strong>📅 Fecha:</strong> ${new Date(proyecto.fecha_publicacion).toLocaleDateString()}</p>
            <button onclick="enviarPropuesta(${proyecto.id})" class="btn-primary">
                📨 Enviar Propuesta
            </button>
        </div>
    `).join('');
}

function enviarPropuesta(proyectoId) {
    alert(`📨 Funcionalidad de enviar propuesta para el proyecto ID: ${proyectoId}\n\nEsta función se implementará próximamente.`);
}