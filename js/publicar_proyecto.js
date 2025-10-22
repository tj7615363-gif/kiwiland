// js/publicar_proyecto.js - VERSIÓN SIMPLE
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formProyecto');
    let enviando = false;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (enviando) return;
        enviando = true;
        
        const boton = form.querySelector('button');
        boton.textContent = 'Publicando...';
        boton.disabled = true;
        
        const formData = new FormData(form);
        
        fetch('../controllers/publicar_proyecto.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(resultado => {
            if (resultado === 'exito') {
                alert('✅ Proyecto publicado correctamente');
                form.reset();
                setTimeout(() => {
                    window.location.href = 'proyectos_disponibles.html';
                }, 1000);
            } else {
                alert('❌ Error: ' + resultado);
            }
        })
        .catch(error => {
            alert('❌ Error de conexión');
        })
        .finally(() => {
            enviando = false;
            boton.textContent = 'Publicar Proyecto';
            boton.disabled = false;
        });
    });
});