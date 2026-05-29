<?php
session_start();

// Verificar si el usuario ha iniciado sesión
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

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Manejo de la solicitud POST para obtener los estados del animal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['animal_id'])) {
    $animal_id = intval($_POST['animal_id']);
    $sql = "SELECT estado_anterior, estado_nuevo, fecha_cambio FROM cambios_estado WHERE animal_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $animal_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $cambios = [];
    while ($row = $result->fetch_assoc()) {
        $cambios[] = $row;
    }
    echo json_encode($cambios);
    exit; // Termina la ejecución después de enviar los datos
}

// Obtener la publicación más reciente para cada animal_id
$sql_latest = "SELECT MAX(id) as id, animal_id FROM cambios_estado GROUP BY animal_id";
$result_max = $conn->query($sql_latest);

// Crear un array con los IDs de los registros más recientes por animal
$latest_records = [];
if ($result_max->num_rows > 0) {
    while ($row = $result_max->fetch_assoc()) {
        $latest_records[] = $row['id'];
    }
}

// Consulta para obtener todas las publicaciones y el nombre de usuario
$sql = "SELECT p.*, lr.nombre_usuario FROM publicaciones p 
        JOIN login_register_db lr ON p.usuario_id = lr.id_usuario 
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);

// Verificar si la consulta fue exitosa
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}
?>

<div class="button-container" style="text-align: center; margin-bottom: 20px;">
    <button style="background-color: #4CAF50; color: white; padding: 40px 80px; font-size: 24px; border: none; border-radius: 5px; cursor: pointer; margin: 10px;" onclick="window.location.href='fundaciones.php'">Fundaciones</button>
    <button style="background-color: #2196F3; color: white; padding: 40px 80px; font-size: 24px; border: none; border-radius: 5px; cursor: pointer; margin: 10px;" onclick="window.location.href='alertas.php'">Alertas</button>
    <button style="background-color: #f44336; color: white; padding: 40px 80px; font-size: 24px; border: none; border-radius: 5px; cursor: pointer; margin: 10px;" onclick="window.location.href='hogares_de_paso.php'">Hogares de Paso</button>
</div>
<div class="main_container"> <!-- Contenedor para las publicaciones -->
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='publication'>";
            echo "<h2> " . htmlspecialchars($row['nombre']) . "</h2>";
            echo "<p>Categoria: " . htmlspecialchars($row['categoria']) . "</p>";
            echo "<p>Estado: " . htmlspecialchars($row['estado']) . "</p>";
            echo "<p>Descripción: " . htmlspecialchars($row['descripcion']) . "</p>";
            echo "<p>Edad: " . htmlspecialchars($row['edad']) . "</p>";
            echo "<p>Ubicación: " . htmlspecialchars($row['ubicacion']) . "</p>";
            echo "<p>Publicado por: " . htmlspecialchars($row['nombre_usuario']) . "</p>";

            // Botón "Conoce su historia"
            echo "<button class='conocer-historia' data-animal-id='" . htmlspecialchars($row['id']) . "'>Conoce su historia</button>";

            // Verificar si el registro es el más reciente para mostrar el botón "Ayuda"
            if (in_array($row['id'], $latest_records)) {
                echo "<button class='ayuda'>Ayuda</button>";
            }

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
            echo "<hr>";
            echo "</div>"; // Cierre de publication
        }
    } else {
        echo "No se encontraron publicaciones.";
    }
    ?>
</div> <!-- Cierre del contenedor -->

<!-- Contenedor para mostrar la historia del animal en un modal -->
<div id="historia-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Historia del Animal</h2>
        <div id="historia-container"></div>
    </div>
</div>
<script>
      document.querySelectorAll('.conocer-historia').forEach(button => {
    button.addEventListener('click', function() {
        const animalId = this.getAttribute('data-animal-id');
        fetchHistoria(animalId);
    });
});

function fetchHistoria(animalId) {
// Lógica para obtener los estados de la base de datos
fetch('mostrar_publicaciones_all.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `animal_id=${animalId}`
})
.then(response => response.json())
.then(data => {
    const historiaContainer = document.getElementById('historia-container');
    historiaContainer.innerHTML = ''; // Limpiar el contenedor

    if (data.length > 0) {
        // Obtener el estado más reciente
        const ultimoCambio = data[data.length - 1];

        data.forEach((cambio, index) => {
            const estadoElement = document.createElement('div');
            estadoElement.innerHTML = `
                <p><strong>Estado Anterior:</strong> ${cambio.estado_anterior}</p>
                <p><strong>Estado Nuevo:</strong> ${cambio.estado_nuevo}</p>
                <p><strong>Fecha Cambio:</strong> ${cambio.fecha_cambio}</p>
                <hr>
            `;

            // Si es el último estado, agregar el botón adecuado
            if (cambio === ultimoCambio) {
                const ayudaButton = document.createElement('button');
                // Cambiar el texto del botón y añadir la redirección según el estado
                if (cambio.estado_nuevo.toLowerCase() === 'vulnerable') {
                    ayudaButton.textContent = 'Se Hogar de Paso';
                    ayudaButton.onclick = function() {
                        window.location.href = 'pagina_hogar_de_paso.php'; // Redirigir a la página de Hogar de Paso
                    };
                } else if (cambio.estado_nuevo.toLowerCase() === 'adoptado') {
                    ayudaButton.textContent = 'Sigue su caso';
                    ayudaButton.onclick = function() {
                        window.location.href = 'pagina_seguimiento.php'; // Redirigir a la página de seguimiento
                    };
                } else if (cambio.estado_nuevo.toLowerCase() === 'recuperacion') {
                    ayudaButton.textContent = 'Dona';
                    ayudaButton.onclick = function() {
                        window.location.href = 'pagina_donaciones.php'; // Redirigir a la página de donaciones
                    };
                } else if (cambio.estado_nuevo.toLowerCase() === 'rescatado') {
                    ayudaButton.textContent = 'Dona';
                    ayudaButton.onclick = function() {
                        window.location.href = 'pagina_donaciones.php'; // Redirigir a la página de donaciones
                    };
                } else {
                    ayudaButton.textContent = 'Ayuda';
                }
                ayudaButton.classList.add('ayuda-modal');
                estadoElement.appendChild(ayudaButton);
            }

            historiaContainer.appendChild(estadoElement);
        });
    } else {
        historiaContainer.innerHTML = '<p>No hay registros de estados disponibles.</p>';
    }

    document.getElementById('historia-modal').style.display = 'block'; // Mostrar el modal
})
.catch(error => console.error('Error:', error));
}


</script>

<?php
$conn->close();
?>
