<?php 
include '../utils_fronted/obtenerdatos_perfilprofecional.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($profesional['nombre']); ?> - TrabajoSoluciones</title>
    <link rel="stylesheet" href="../css/estilos_navegacion.css">
    <link rel="stylesheet" href="../css/perfil_profesional.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <a href="../index.php">🏠 Inicio</a>
                <a href="busqueda.php">🔍 Buscar</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="chat.php">💬 Chat</a>
                    <span style="color: white; margin-left: 15px;">
                        Hola, <?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Usuario'); ?>
                    </span>
                <?php else: ?>
                    <a href="login.html">🔑 Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="perfil-container">
        <!-- Header del Perfil -->
        <div class="perfil-header">
            <div class="perfil-avatar">
                <div class="avatar-grande">
                    <?php echo strtoupper(substr($profesional['nombre'], 0, 1) . substr($profesional['apellido'], 0, 1)); ?>
                </div>
            </div>
            
            <div class="perfil-info">
                <h1><?php echo htmlspecialchars($profesional['nombre'] . ' ' . $profesional['apellido']); ?></h1>
                <p class="especialidad-principal"><?php echo htmlspecialchars($profesional['especialidad_principal']); ?></p>
                
                <div class="estadisticas">
                    <div class="stat">
                        <span class="valor">⭐ <?php echo $profesional['promedio_calificacion'] ? number_format($profesional['promedio_calificacion'], 1) : 'N/A'; ?></span>
                        <span class="label">Calificación</span>
                    </div>
                    <div class="stat">
                        <span class="valor">🛠️ <?php echo $profesional['total_trabajos']; ?></span>
                        <span class="label">Trabajos</span>
                    </div>
                    <div class="stat">
                        <span class="valor">💰 $<?php echo $profesional['tarifa_hora']; ?>/h</span>
                        <span class="label">Tarifa</span>
                    </div>
                </div>
                
                <div class="estado-disponibilidad <?php echo $profesional['disponibilidad']; ?>">
                    <?php 
                    $disponibilidad_text = [
                        'disponible' => '✅ Disponible para nuevos proyectos',
                        'ocupado' => '⏳ Ocupado - Consultar disponibilidad', 
                        'no-disponible' => '❌ No disponible temporalmente'
                    ];
                    echo $disponibilidad_text[$profesional['disponibilidad']] ?? '❓ Estado desconocido';
                    ?>
                </div>
            </div>
            
            <div class="perfil-acciones">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="chat.php?contacto_id=<?php echo $profesional['id']; ?>" class="btn-contactar">💬 Enviar Mensaje</a>
                <?php else: ?>
                    <a href="login.html" class="btn-contactar">🔑 Iniciar Sesión para Contactar</a>
                <?php endif; ?>
                <a href="busqueda.php" class="btn-volver">← Volver a Búsqueda</a>
            </div>
        </div>

        <!-- Sección de Información -->
        <div class="perfil-secciones">
            <!-- Columna izquierda -->
            <div class="columna-izquierda">
                <!-- Sobre el Profesional -->
                <section class="seccion">
                    <h2>👨‍💼 Sobre Mí</h2>
                    <div class="seccion-contenido">
                        <p class="descripcion"><?php echo htmlspecialchars($profesional['descripcion'] ?? 'Profesional dedicado y comprometido con la calidad del trabajo.'); ?></p>
                        
                        <?php if (!empty($profesional['experiencia'])): ?>
                            <div class="experiencia">
                                <h4>📋 Experiencia</h4>
                                <p><?php echo htmlspecialchars($profesional['experiencia']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="categorias">
                            <h4>📌 Categorías</h4>
                            <div class="tags">
                                <?php 
                                $categorias_array = $profesional['categorias'] ? explode(', ', $profesional['categorias']) : ['General'];
                                foreach ($categorias_array as $categoria): 
                                ?>
                                    <span class="tag"><?php echo htmlspecialchars(trim($categoria)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Portfolio -->
                <?php if (!empty($portfolio)): ?>
                <section class="seccion">
                    <h2>🖼️ Portfolio</h2>
                    <div class="seccion-contenido">
                        <div class="portfolio-grid">
                            <?php foreach ($portfolio as $trabajo): ?>
                                <div class="portfolio-item">
                                    <?php if ($trabajo['imagen_url']): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($trabajo['imagen_url']); ?>" alt="<?php echo htmlspecialchars($trabajo['titulo']); ?>">
                                    <?php else: ?>
                                        <div class="portfolio-placeholder">📷</div>
                                    <?php endif; ?>
                                    <div class="portfolio-info">
                                        <h5><?php echo htmlspecialchars($trabajo['titulo']); ?></h5>
                                        <p><?php echo htmlspecialchars($trabajo['descripcion']); ?></p>
                                        <small><?php echo date('M Y', strtotime($trabajo['fecha_trabajo'])); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
                <?php endif; ?>
            </div>

            <!-- Columna derecha -->
            <div class="columna-derecha">
                <!-- Información de Contacto -->
                <section class="seccion">
                    <h2>📞 Información de Contacto</h2>
                    <div class="seccion-contenido">
                        <div class="info-contacto">
                            <div class="contacto-item">
                                <span class="icono">📧</span>
                                <span><?php echo htmlspecialchars($profesional['email']); ?></span>
                            </div>
                            <?php if ($profesional['telefono']): ?>
                            <div class="contacto-item">
                                <span class="icono">📱</span>
                                <span><?php echo htmlspecialchars($profesional['telefono']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="verificaciones">
                            <?php if ($profesional['documentacion_verificada']): ?>
                                <div class="verificacion-item">
                                    <span class="icono">✅</span>
                                    <span>Documentación Verificada</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($profesional['antecedentes_verificados']): ?>
                                <div class="verificacion-item">
                                    <span class="icono">✅</span>
                                    <span>Antecedentes Verificados</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            <!-- Sección de Reseñas Mejorada -->
            <section class="seccion">
                <h2>⭐ Reseñas de Clientes (<?php echo count($resenas); ?>)</h2>
                <div class="seccion-contenido">
                    <?php if (!empty($resenas)): ?>
                        <div class="resenas-lista">
                            <?php foreach ($resenas as $resena): ?>
                                <div class="resena">
                                    <div class="resena-header">
                                        <div class="resena-cliente">
                                            <strong><?php echo htmlspecialchars($resena['nombre'] . ' ' . $resena['apellido']); ?></strong>
                                            <?php if ($resena['proyecto_titulo']): ?>
                                                <span class="proyecto-titulo"> - <?php echo htmlspecialchars($resena['proyecto_titulo']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="resena-rating">
                                            <?php echo str_repeat('⭐', $resena['puntuacion']); ?>
                                            <span class="puntuacion-numero">(<?php echo $resena['puntuacion']; ?>/5)</span>
                                        </div>
                                    </div>
                                    <p class="comentario">"<?php echo htmlspecialchars($resena['comentario']); ?>"</p>
                                    <small class="fecha-resena">📅 <?php echo date('d M Y', strtotime($resena['fecha_calificacion'])); ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="sin-resenas">Aún no hay reseñas para este profesional.</p>
                    <?php endif; ?>
                    
                    <!-- Formulario para agregar reseña -->
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_tipo'] === 'cliente'): ?>
                    <div class="agregar-resena">
                        <h3>📝 Dejar una Reseña</h3>
                        <form id="formResena" method="POST">
                            <input type="hidden" name="profesional_id" value="<?php echo $profesional['id']; ?>">
                            
                            <div class="form-group">
                                <label>Calificación:</label>
                                <select name="puntuacion" required class="select-rating">
                                    <option value="">Selecciona una puntuación</option>
                                    <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                                    <option value="4">⭐⭐⭐⭐ Muy Bueno</option>
                                    <option value="3">⭐⭐⭐ Bueno</option>
                                    <option value="2">⭐⭐ Regular</option>
                                    <option value="1">⭐ Malo</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Tu Reseña:</label>
                                <textarea name="comentario" rows="4" placeholder="Comparte tu experiencia trabajando con este profesional..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn-resena">📤 Enviar Reseña</button>
                        </form>
                    </div>
                    <?php elseif (!isset($_SESSION['user_id'])): ?>
                        <p class="info-resena">🔑 <a href="login.html">Inicia sesión</a> como cliente para dejar una reseña</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Agregar este CSS -->
            <style>
            .trabajos-lista {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }

            .trabajo-item {
                padding: 15px;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                background: #f9f9f9;
            }

            .trabajo-info {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
                font-size: 0.9em;
                color: #666;
            }

            .resenas-lista {
                display: flex;
                flex-direction: column;
                gap: 20px;
                margin-bottom: 30px;
            }

            .resena {
                padding: 15px;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                background: white;
            }

            .resena-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
            }

            .resena-cliente {
                font-weight: bold;
            }

            .proyecto-titulo {
                font-weight: normal;
                color: #666;
            }

            .resena-rating {
                display: flex;
                align-items: center;
                gap: 5px;
            }

            .puntuacion-numero {
                font-size: 0.9em;
                color: #666;
            }

            .comentario {
                margin: 10px 0;
                line-height: 1.5;
            }

            .fecha-resena {
                color: #888;
            }

            .agregar-resena {
                padding: 20px;
                background: #f8f9fa;
                border-radius: 8px;
                border: 1px solid #e0e0e0;
            }

            .select-rating {
                width: 100%;
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px;
            }

            .btn-resena {
                background: #28a745;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }

            .btn-resena:hover {
                background: #218838;
            }

            .sin-trabajos, .sin-resenas, .info-resena {
                text-align: center;
                padding: 20px;
                color: #666;
                font-style: italic;
            }
            </style>

            <!-- Agregar este JavaScript -->
            <script>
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
            </script>

              
</body>
</html>