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

// Procesar el formulario de registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = $_POST['nombre_usuario'];
    $password_usuario = password_hash($_POST['password_usuario'], PASSWORD_DEFAULT); // Encriptar la contraseña
    $rol = $_POST['rol'];
    $correo_usuario = $_POST['correo_usuario'];

    // Verificar si el correo ya está registrado
    $sql_verificar = "SELECT * FROM login_register_db WHERE correo_usuario = '$correo_usuario'";
    $result_verificar = $conn->query($sql_verificar);

    if ($result_verificar->num_rows > 0) {
        echo "Este correo ya está registrado.";
    } else {
        // Insertar datos en la tabla login_register_db
        $sql_insert = "INSERT INTO login_register_db (nombre_usuario, password_usuario, rol, correo_usuario) 
                       VALUES ('$nombre_usuario', '$password_usuario', '$rol', '$correo_usuario')";
        if ($conn->query($sql_insert) === TRUE) {
            echo "Registro exitoso.";
        } else {
            echo "Error: " . $sql_insert . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>
