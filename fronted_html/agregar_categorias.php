<?php
// agregar_categorias.php - Script temporal para agregar categorías
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Agregando categorías de prueba...</h2>";

// Categorías a agregar
$categorias = [
    ['electricidad', 'Instalaciones eléctricas y reparaciones'],
    ['fontaneria', 'Trabajos de plomería y fontanería'],
    ['carpinteria', 'Trabajos en madera y muebles'],
    ['pintura', 'Pintura residencial y comercial'],
    ['jardineria', 'Diseño y mantenimiento de jardines'],
    ['limpieza', 'Servicios de limpieza profesional'],
    ['albañileria', 'Trabajos de albañilería y mampostería']
];

try {
    // Agregar categorías
    $query_cat = "INSERT INTO categorias (nombre, descripcion, activa) VALUES (?, ?, 1)";
    $stmt_cat = $db->prepare($query_cat);
    
    $categorias_agregadas = 0;
    foreach ($categorias as $categoria) {
        // Verificar si ya existe
        $check_query = "SELECT id FROM categorias WHERE nombre = ?";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->execute([$categoria[0]]);
        
        if (!$check_stmt->fetch()) {
            $stmt_cat->execute([$categoria[0], $categoria[1]]);
            $categorias_agregadas++;
            echo "<p>✅ Categoría agregada: <strong>{$categoria[0]}</strong></p>";
        } else {
            echo "<p>⚠️ Categoría ya existe: <strong>{$categoria[0]}</strong></p>";
        }
    }
    
    echo "<h3>Se agregaron {$categorias_agregadas} nuevas categorías</h3>";
    
    // Asignar categorías a profesionales
    echo "<h2>Asignando categorías a profesionales...</h2>";
    
    $query_asignar = "INSERT INTO profecionales_categorias (profecional_id, categoria_id, años_experiencia) VALUES (?, ?, ?)";
    $stmt_asignar = $db->prepare($query_asignar);
    
    // Mapeo de profesionales a categorías
    $asignaciones = [
        [1, 1, 5],  // Constructor -> construcción
        [2, 2, 3],  // Reformas -> reformas  
        [3, 3, 4],  // Electricista -> electricidad
        [4, 4, 8],  // Fontanero -> fontanería
        [5, 5, 6]   // Carpintero -> carpintería
    ];
    
    $asignaciones_hechas = 0;
    foreach ($asignaciones as $asignacion) {
        // Verificar si ya existe
        $check_asign = "SELECT id FROM profecionales_categorias WHERE profecional_id = ? AND categoria_id = ?";
        $check_stmt = $db->prepare($check_asign);
        $check_stmt->execute([$asignacion[0], $asignacion[1]]);
        
        if (!$check_stmt->fetch()) {
            $stmt_asignar->execute($asignacion);
            $asignaciones_hechas++;
            echo "<p>✅ Asignado profesional {$asignacion[0]} → categoría {$asignacion[1]}</p>";
        } else {
            echo "<p>⚠️ Asignación ya existe: profesional {$asignacion[0]} → categoría {$asignacion[1]}</p>";
        }
    }
    
    echo "<h3>Se hicieron {$asignaciones_hechas} asignaciones</h3>";
    echo "<hr>";
    echo "<p><a href='../fronted_html/busqueda.php'>🔍 Ir a probar la búsqueda</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

ESTO NO ES PARTE DEL SISTEMA SOLO ES PRUEBA