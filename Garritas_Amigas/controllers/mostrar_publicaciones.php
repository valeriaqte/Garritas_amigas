<?php
// Verificar si el usuario ha iniciado sesión

if (!isset($_SESSION['id_usuario'])) {
    echo "No has iniciado sesión. Por favor, inicia sesión para continuar.";
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "usuarios";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener las publicaciones del usuario actual
$sql = "SELECT * FROM publicaciones WHERE usuario_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

// Verificar si la consulta fue preparada correctamente
if (!$stmt) {
    die("Error en la consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
?>



<div class="main_container"> <!-- Contenedor para las publicaciones -->
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='publication'>";
            echo "<h2>Categoria: " . htmlspecialchars($row['categoria']) . "</h2>";
            echo "<p>Estado: " . htmlspecialchars($row['estado']) . "</p>";
            echo "<p>Descripción: " . htmlspecialchars($row['descripcion']) . "</p>";
            echo "<p>Edad: " . htmlspecialchars($row['edad']) . "</p>";
            echo "<p>Ubicación: " . htmlspecialchars($row['ubicacion']) . "</p>";

            // Mostrar fotos en un slider si existen
            if (!empty($row['fotos'])) {
                $fotos = explode(',', $row['fotos']);
                echo "<div class='image-slider'>";
                echo "<div class='image-container'>";
                foreach ($fotos as $index => $foto) {
                    echo "<img src='" . htmlspecialchars($foto) . "' alt='Foto del animal' class='slide' data-index='$index'>";
                }
                echo "</div>"; // Cierre de image-container
                echo "<button class='slider-button prev' onclick='changeImage(this, -1)'>❮</button>";
                echo "<button class='slider-button next' onclick='changeImage(this, 1)'>❯</button>";
                echo "</div>"; // Cierre de image-slider
            } else {
                echo "<p>No hay fotos disponibles.</p>";
            }

            echo "<p>Fecha de publicación: " . htmlspecialchars($row['created_at']) . "</p>";
            echo "<a href='../cambiar_estado.php?animal_id=" . htmlspecialchars($row['id']) . "' class='cambiar-estado-button'>Cambiar estado</a>";

            echo "<hr>";
            echo "</div>"; // Cierre de publication
        }
    } else {
        echo "No se encontraron publicaciones.";
    }
    ?>
</div> <!-- Cierre del contenedor -->
<?php
$stmt->close();
$conn->close();
?>



