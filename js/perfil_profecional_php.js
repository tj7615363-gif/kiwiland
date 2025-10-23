 document.addEventListener('DOMContentLoaded', function() {
                const formResena = document.getElementById('formResena');
                
                if (formResena) {
                    formResena.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const submitBtn = this.querySelector('button[type="submit"]');
                        const originalText = submitBtn.textContent;
                        
                        submitBtn.textContent = 'Enviando...';
                        submitBtn.disabled = true;
                        
                        fetch('../controllers/agregar_resena.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('✅ ' + data.message);
                                this.reset();
                                location.reload(); // Recargar para ver la nueva reseña
                            } else {
                                alert('❌ ' + data.message);
                            }
                        })
                        .catch(error => {
                            alert('❌ Error de conexión');
                        })
                        .finally(() => {
                            submitBtn.textContent = originalText;
                            submitBtn.disabled = false;
                        });
                    });
                }
            });