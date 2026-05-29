<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Hogar de Paso</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        .form-container h2 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            height: 100px;
            resize: none;
        }
        .form-group input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .form-group input[type="submit"]:hover {
            background-color: #218838;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Formulario para Hogar de Paso</h2>
        <form action="../controllers/procesar_hogar_paso.php" method="POST">
            <!-- Campo para demostrar capacidad económica -->
            <div class="form-group">
                <label for="capacidad_economica">¿Cómo demuestras tu capacidad económica?</label>
                <textarea id="capacidad_economica" name="capacidad_economica" required></textarea>
            </div>

            <!-- Campo para demostrar vivienda y espacio -->
            <div class="form-group">
                <label for="vivienda_espacio">Describe tu vivienda y espacio disponible para los animales:</label>
                <textarea id="vivienda_espacio" name="vivienda_espacio" required></textarea>
            </div>

            <!-- Campo para demostrar tiempo y dedicación -->
            <div class="form-group">
                <label for="tiempo_dedicacion">¿Cuánto tiempo y dedicación puedes ofrecer al cuidado de un animal?</label>
                <textarea id="tiempo_dedicacion" name="tiempo_dedicacion" required></textarea>
            </div>

            <!-- Botón para enviar el formulario -->
            <div class="form-group">
                <input type="submit" value="Enviar">
              
            </div>
        </form>
    </div>

</body>
</html>
