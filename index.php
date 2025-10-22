<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Profesionales</title>
    <link rel="stylesheet" href="css/estilos_navegacion.css">
    <link rel="stylesheet" href="css/barra_navegacion.css">

</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">TrabajoSoluciones</h1>
            <div class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Usuario logueado -->
                    <span>Hola, <?php echo $_SESSION['user_nombre']; ?></span>
                    <a href="controllers/logout.php">Cerrar Sesión</a>
                    <a href="fronted_html/chat.php">chat</a>
                    <a href="./fronted_html/publicar_proyecto.html">Publicar proyecto</a>
                    <a href="./fronted_html/proyectos_disponibles.html"> proyecotos disponibles</a>
            
                <?php else: ?>
                    <!-- Usuario no logueado -->
                    <a href="fronted_html/login.html">Iniciar Sesión</a>
                    <a href="fronted_html/register.html">Registrarse</a>
                    
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="hero">
        <div class="hero-content">
            <h2>Encuentra los mejores profesionales para tus proyectos</h2>
            <p>Conectamos clientes con profesionales calificados en construcción y reformas</p>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="user-welcome">
                    <h3>¡Bienvenido de vuelta, <?php echo $_SESSION['user_nombre']; ?>!</h3>
                    <p>Tipo de usuario: <strong><?php echo $_SESSION['user_tipo']; ?></strong></p>
                    <p>Email: <strong><?php echo $_SESSION['user_email']; ?></strong></p>
                    
                    <div class="action-buttons">
                        <a href="fronted_html/busqueda.php" class="btn-primary">Buscar Profesionales</a>
                        <a href="fronted_html/perfil.html" class="btn-secondary">Mi Perfil</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="fronted_html/busqueda.html" class="btn-primary">Buscar Profesionales</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>