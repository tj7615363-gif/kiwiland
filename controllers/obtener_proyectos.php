<?php
// controllers/obtener_proyectos.php - CON GESTIÓN
session_start();
require_once '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

$user_id = $_SESSION['user_id'] ?? 0;

try {
    $sql = "SELECT p.*, c.nombre as categoria_nombre, u.nombre as cliente_nombre 
            FROM proyectos p 
            JOIN categorias c ON p.categoria_id = c.id 
            JOIN usuarios u ON p.cliente_id = u.id 
            WHERE p.estado = 'publicado' 
            ORDER BY p.fecha_publicacion DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($proyectos as $proyecto) {
        $es_propietario = ($proyecto['cliente_id'] == $user_id);
        
        echo "<div class='project-card'>";
        echo "<h3>" . htmlspecialchars($proyecto['titulo']) . "</h3>";
        echo "<p><strong>Categoría:</strong> " . htmlspecialchars($proyecto['categoria_nombre']) . "</p>";
        echo "<p><strong>Descripción:</strong> " . htmlspecialchars($proyecto['descripcion']) . "</p>";
        echo "<p><strong>Presupuesto:</strong> $" . htmlspecialchars($proyecto['presupuesto_estimado']) . "</p>";
        echo "<p><strong>Ubicación:</strong> " . htmlspecialchars($proyecto['ubicacion']) . "</p>";
        echo "<p><strong>Publicado por:</strong> " . htmlspecialchars($proyecto['cliente_nombre']) . "</p>";
        echo "<p><strong>Fecha:</strong> " . date('d/m/Y', strtotime($proyecto['fecha_publicacion'])) . "</p>";
        
        // Botón para enviar propuesta (si NO es el propietario)
        if (!$es_propietario) {
            echo "<button class='btn-primary' onclick='enviarPropuesta(" . $proyecto['id'] . ")'>📨 Enviar Propuesta</button>";
        }
        
        // Botones de gestión (solo para el propietario)
        if ($es_propietario) {
            echo "<div class='acciones-propietario'>";
            echo "<button class='btn-editar' onclick='editarProyecto(" . $proyecto['id'] . ")'>✏️ Editar</button>";
            echo "<button class='btn-eliminar' onclick='eliminarProyecto(" . $proyecto['id'] . ")'>🗑️ Eliminar</button>";
            echo "</div>";
        }
        
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<p>Error al cargar proyectos</p>";
}
?>