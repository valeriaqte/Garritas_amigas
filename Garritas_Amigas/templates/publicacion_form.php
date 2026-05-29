<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Publicación</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script>
        // Obtener el rol del usuario desde PHP. Asegúrate de que esté configurado en tu backend.
        const rolUsuario = "<?php echo $_SESSION['rol'] ?? 'invitado'; ?>";

        document.addEventListener("DOMContentLoaded", function() {
            const estadoSelect = document.getElementById("estado");

            // Si el rol es 'ayudante', solo permitir la opción 'vulnerable'
            if (rolUsuario === 'ayudante') {
                // Eliminar todas las opciones existentes
                estadoSelect.innerHTML = '';

                // Añadir solo la opción "vulnerable"
                const option = document.createElement("option");
                option.value = "vulnerable";
                option.text = "Sin responsable";
                estadoSelect.appendChild(option);
            }
        });
    </script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Crear Publicación</h1>
        <form action="../controllers/guardar_publicacion.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="estado">Estado del Animal:</label>
                <select id="estado" name="estado" class="form-control" required>
                    <!-- Opciones originales, se reemplazarán por JavaScript si el rol es "ayudante" -->
                    <option value="vulnerable">Sin responsable</option>
                    <option value="rescatado">Rescatado</option>
                    <option value="recuperacion">En recuperación</option>
                    <option value="adoptado">Adoptado</option>
                    <option value="recuperado">Recuperado</option>
                </select>
            </div>
            <div class="form-group">
                <label for="categoria">Categoría:</label>
                <select id="categoria" name="categoria" class="form-control" required>
                    <option value="cachorros">Cachorros</option>
                    <option value="embarazadas">Embarazadas</option>
                    <option value="accidentados">Accidentados</option>
                    <option value="parqueaderos">Parqueaderos</option>
                    <option value="desorientados">Desorientados</option>
                    <option value="celo">En Celo</option>
                    <option value="maltrato">Maltrato</option>
                </select>
            </div>
            <div class="form-group">
                <label for="descripcion">Descripción del Animal:</label>
                <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="edad">Edad Aproximada:</label>
                <input type="number" id="edad" name="edad" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="ubicacion">Ubicación:</label>
                <input type="text" id="ubicacion" name="ubicacion" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="fotos">Fotos del Animal:</label>
                <input type="file" id="fotos" name="fotos[]" class="form-control-file" multiple required>
            </div>
            <button type="submit" class="btn btn-primary">Publicar</button>
        </form>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
