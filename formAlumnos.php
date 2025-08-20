<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "Ceti_Abril";
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Alumnos</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1c1c1c;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .container {
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            padding: 30px;
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        .input-icon {
            display: flex;
            align-items: center;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 8px;
        }

        .input-icon img {
            width: 30px;
            height: 30px;
            margin-right: 10px;
        }

        .input-icon input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 16px;
            background-color: transparent;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        input[type="submit"],
        input[type="reset"] {
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            color: white;
        }

        input[type="submit"] {
            background-color: #1ea824;
        }

        input[type="submit"]:hover {
            background-color: #007306;
        }

        input[type="reset"] {
            background-color: #e74c3c;
        }

        input[type="reset"]:hover {
            background-color: #c0392b;
        }

        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Registro de Alumnos</h2>
    <form action="#" method="post">

        <!-- ID -->
        <div class="form-group">
            <label for="Id_alumno">ID del Alumno:</label>
            <div class="input-icon">
                <img src="img/id.png" alt="ID Icono">
                <input type="text" id="Id_alumno" name="Id_alumno" placeholder="Ingrese el ID del alumno" required>
            </div>
        </div>

        <!-- Nombre -->
        <div class="form-group">
            <label for="Nombre">Nombre Completo:</label>
            <div class="input-icon">
                <img src="img/nombre.png" alt="Nombre Icono">
                <input type="text" id="Nombre" name="Nombre" placeholder="Ingrese el nombre completo" required>
            </div>
        </div>

        <!-- Semestre -->
        <div class="form-group">
            <label for="Semestre">Semestre:</label>
            <div class="input-icon">
                <img src="img/semestre.png" alt="Semestre Icono">
                <input type="text" id="Semestre" name="Semestre" placeholder="Ingrese semestre" required>
            </div>
        </div>

        <!-- Carrera -->
        <div class="form-group">
            <label for="Carrera">Carrera:</label>
            <div class="input-icon">
                <img src="img/carrera.png" alt="Carrera Icono">
                <input type="text" id="Carrera" name="Carrera" placeholder="Ingrese carrera" required>
            </div>
        </div>

        <div class="buttons">
            <input type="submit" name="registro" value="Registrar">
            <input type="reset" value="Limpiar">
        </div>
    </form>

    <?php
    if (isset($_POST['registro'])) {
        $Id_alumno = $_POST['Id_alumno'];
        $Nombre = $_POST['Nombre'];
        $Semestre = $_POST['Semestre'];
        $Carrera = $_POST['Carrera'];

        $sql = "INSERT INTO Alumnos VALUES('$Id_alumno', '$Nombre', '$Semestre', '$Carrera')";
        $resultado = mysqli_query($enlace, $sql);

        if ($resultado) {
            echo '<div class="message success">Alumno registrado correctamente</div>';
        } else {
            echo '<div class="message error">Error al registrar alumno</div>';
        }
    }
    ?>
</div>
</body>
</html>


