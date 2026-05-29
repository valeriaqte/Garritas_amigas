<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    echo "No has iniciado sesión. Por favor, inicia sesión para continuar.";
    exit;
}

// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "usuarios";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener las publicaciones con estado vulnerable, y los datos del usuario que hizo la publicación
$sql = "SELECT p.*, u.nombre_usuario 
        FROM publicaciones p
        JOIN login_register_db u ON p.usuario_id = u.id_usuario
        WHERE p.estado = 'vulnerable'
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicaciones Vulnerables</title>
    <link rel="stylesheet" href="../css/style.css"> <!-- Vinculación del CSS -->

   
</head>
<body>

<div class="container_responsable"> <!-- Contenedor para las publicaciones -->
    <h1>Publicaciones en Estado Vulnerable</h1>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='publication_responsable'>";
            echo "<h2>Categoria: " . htmlspecialchars($row['categoria']) . "</h2>";
            echo "<p>Nombre: " . htmlspecialchars($row['nombre']) . "</p>";
            echo "<p>Estado: " . htmlspecialchars($row['estado']) . "</p>";
            echo "<p>Descripción: " . htmlspecialchars($row['descripcion']) . "</p>";
            echo "<p>Edad: " . htmlspecialchars($row['edad']) . "</p>";
            echo "<p>Ubicación: " . htmlspecialchars($row['ubicacion']) . "</p>";
            echo "<p>Fecha de publicación: " . htmlspecialchars($row['created_at']) . "</p>";
          
            
            // Datos del usuario que hizo la publicación
            echo "<h3>Información del usuario</h3>";
            echo "<p>Publicado por: " . htmlspecialchars($row['nombre_usuario']) . "</p>";
            

            echo "</div>"; // Cierre de publication
        }
    } else {
        echo "<p>No se encontraron publicaciones en estado vulnerable.</p>";
    }
    ?>
</div> <!-- Cierre del contenedor -->

<?php
$conn->close();
?>

</body>
</html>
