<?php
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

// Obtener los animales
$sql_animales = "SELECT id, nombre FROM publicaciones";
$result_animales = $conn->query($sql_animales);

// Verificar si la consulta de animales fue exitosa
if ($result_animales === false) {
    die("Error en la consulta de animales: " . $conn->error);
}

// Obtener los responsables
$sql_usuarios = "SELECT id_usuario, nombre_usuario FROM login_register_db";
$result_usuarios = $conn->query($sql_usuarios);

// Verificar si la consulta de usuarios fue exitosa
if ($result_usuarios === false) {
    die("Error en la consulta de usuarios: " . $conn->error);
}

// Obtener los estados posibles
$estados = ["vulnerable", "rescatado", "", "recuperado", "adoptado"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nuevo_id_usuario = $_POST['id_usuario'];
    $nuevo_estado = $_POST['estado'];

    // Obtener el responsable actual y el estado anterior para registrar el cambio
    $sql_estado_actual = "SELECT usuario_id, estado FROM publicaciones WHERE id = $id";
    $result_estado_actual = $conn->query($sql_estado_actual);

    // Verificar si la consulta de estado fue exitosa
    if ($result_estado_actual === false) {
        die("Error en la consulta del estado actual: " . $conn->error);
    }

    // Verificar si se encontraron resultados
    if ($result_estado_actual->num_rows > 0) {
        $row_estado_actual = $result_estado_actual->fetch_assoc();

        $responsable_anterior_id = $row_estado_actual['usuario_id'];
        $estado_anterior = $row_estado_actual['estado'];

        // Validar si se intenta cambiar a estado "estable" desde "grave"
        if ($estado_anterior == 'vulnerable' && $nuevo_estado == 'rescatado') {
            echo "<script>alert('Debes pasar por un filtro para cambiar el esstado " . $nuevo_estado . " desde " . $estado_anterior . ".');</script>";
        } else {
            // Actualizar el responsable y el estado del animal
            $sql_update = "UPDATE publicaciones SET usuario_id = $nuevo_id_usuario, estado = '$nuevo_estado' WHERE id = $id";
            if ($conn->query($sql_update) === false) {
                die("Error al actualizar el estado: " . $conn->error);
            }

            // Agregar registro a cambios de estado
            $sql_cambios_estado = "INSERT INTO cambios_estado (animal_id, estado_anterior, estado_nuevo, fecha_cambio) 
                                   VALUES ($id, '$estado_anterior', '$nuevo_estado', NOW())";
            if ($conn->query($sql_cambios_estado) === false) {
                die("Error al registrar el cambio de estado: " . $conn->error);
            }

            echo "<script>alert('Estado y responsable actualizados con éxito.');</script>";
        }
    } else {
        echo "<script>alert('No se encontró el animal con ID: $id.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Estado y Responsable del Animal</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Vinculación del CSS -->

   
</head>
<body>
    <h1>Cambiar Estado y Responsable del Animal</h1>
    <form class='change_status'method="POST" action="">
        <label class='label_status' for="id">Seleccionar Animal:</label>
        <select name="id" id="id" required>
            <?php
            if ($result_animales->num_rows > 0) {
                while($row = $result_animales->fetch_assoc()) {
                    echo "<option value='".$row['id']."'>".$row['nombre']."</option>";
                }
            } else {
                echo "<option value=''>No hay animales disponibles</option>";
            }
            ?>
        </select>
        
        <label for="id_usuario">Seleccionar Nuevo Responsable:</label>
        <select class='select_status_form' name="id_usuario" id="id_usuario" required>
            <?php
            if ($result_usuarios->num_rows > 0) {
                while($row = $result_usuarios->fetch_assoc()) {
                    echo "<option value='".$row['id_usuario']."'>".$row['nombre_usuario']."</option>";
                }
            } else {
                echo "<option value=''>No hay responsables disponibles</option>";
            }
            ?>
        </select>

        <label for="estado">Seleccionar Nuevo Estado:</label>
        <select name="estado" id="estado" required>
            <?php
            foreach ($estados as $estado) {
                echo "<option value='$estado'>$estado</option>";
            }
            ?>
        </select>
        
        <input class='input_status' type="submit" value="Actualizar Estado y Responsable">
    </form>
</body>
</html>
