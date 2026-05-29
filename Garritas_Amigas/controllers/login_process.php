<?php
session_start();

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

// Procesar el formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo_usuario = $_POST['correo_usuario'];
    $password_usuario = $_POST['password_usuario'];

    // Consultar si el usuario existe en la base de datos
    $sql = "SELECT * FROM login_register_db WHERE correo_usuario = '$correo_usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Obtener los datos del usuario
        $usuario = $result->fetch_assoc();

        // Verificar la contraseña
        if (password_verify($password_usuario, $usuario['password_usuario'])) {
            // Establecer variables de sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
            $_SESSION['rol'] = $usuario['rol'];

            // Verificar el rol y redirigir al dashboard correspondiente
            if ($usuario['rol'] == 'ayudante') {
                header("Location: ../templates/ayudante_dashboard.php");
                exit;
            } elseif ($usuario['rol'] == 'fundacion') {
                header("Location: ../templates/fundacion_dashboard.php");
                exit;
            } else {
                echo "Rol no reconocido.";
            }
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "No se encontró una cuenta con ese correo electrónico.";
    }
}

$conn->close();
?>
