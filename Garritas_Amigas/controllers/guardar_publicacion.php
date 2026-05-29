<?php
session_start();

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

// Verificar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $estado = $_POST['estado'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $edad = $_POST['edad'];
    $ubicacion = $_POST['ubicacion'];
    $nombre = $_POST['nombre'];
    $created_at = date("Y-m-d H:i:s");  // Obtener la fecha y hora actual
    
    // Verificar si se han subido archivos
    if (isset($_FILES['fotos'])) {
        $fotos = $_FILES['fotos'];

        // Procesar cada archivo subido
        $fotos_guardadas = [];
        foreach ($fotos['error'] as $index => $error) {
            if ($error === UPLOAD_ERR_OK) {
                // Ruta de destino para cada archivo
                $nombre_foto = basename($fotos['name'][$index]);
                $ruta_foto = "../uploads/" . $nombre_foto;

                // Mover el archivo a la carpeta de destino
                if (move_uploaded_file($fotos['tmp_name'][$index], $ruta_foto)) {
                    $fotos_guardadas[] = $ruta_foto;
                } else {
                    echo "Error al mover el archivo " . $fotos['name'][$index] . " a la carpeta de destino.<br>";
                }
            } else {
                // Manejar los errores en la subida de archivos
                echo "Error al subir la foto. Código de error: " . $error . "<br>";
            }
        }

        // Convertir las fotos guardadas en una cadena separada por comas
        $fotos_guardadas_str = implode(",", $fotos_guardadas);

        // Guardar la publicación en la base de datos
        $sql = "INSERT INTO publicaciones (estado, categoria, descripcion, edad, ubicacion, usuario_id, created_at, fotos, nombre) 
                VALUES ('$estado', '$categoria', '$descripcion', '$edad', '$ubicacion', '$id_usuario', '$created_at', '$fotos_guardadas_str', '$nombre')";

        if ($conn->query($sql) === TRUE) {
            echo "Publicación registrada correctamente.<br>";
            
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "No se ha subido ninguna foto.";
    }
} else {
    echo "Método de solicitud no válido.";
}

$conn->close();
?>
