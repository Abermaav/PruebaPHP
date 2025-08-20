<?php
$servidor ="localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "Ceti_Abril";
$enlace= mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Maestros</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1c1c1c;
            margin: 0;
            padding: 200px;
            display: flex;
            justify-content: center;
        }

        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        input[type="submit"], input[type="reset"] {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"] {
            background-color: #559c45;
            color: white;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        input[type="reset"] {
            background-color: #e74c3c;
            color: white;
        }

        input[type="reset"]:hover {
            background-color: #c0392b;
        }

        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .input-icon {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 2px;
            padding: 1px;
            background-color: white;
        }

        .input-icon img {
            width: 55px;
            height: 55px;
            margin-right: 1px;
        }

        .input-icon input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Registro de Maestros</h2>

    <form action="#" name="maestros" method="post">
        <div class="form-group">
            <label for="Id_mtro">ID del Maestro:</label>
            <div class="input-icon">
                <img src="img/id.png" alt="ID Icono">
            <input type="text" id="Id_mtro" name="Id_mtro" placeholder="Ingrese el ID del maestro" required>
            </div>
        </div>

        <div class="form-group">
            <label for="Nombre">Nombre Completo:</label>
            <div class="input-icon">
                <img src="img/nombre.png" alt="ID Icono">
            <input type="text" id="Nombre" name="Nombre" placeholder="Ingrese el nombre completo" required>
            </div>
        </div>

        <div class="form-group">
            <label for="Especialidad">Especialidad:</label>
            <div class="input-icon">
                <img src="img/especialidad.png" alt="ID Icono">
            <input type="text" id="Especialidad" name="Especialidad" placeholder="Ingrese la especialidad" required>
            </div>
        </div>

        <div class="buttons">
            <input type="submit" name="registro2" value="Registrar">
            <input type="reset" value="Limpiar">
        </div>
    </form>

    <?php
    if(isset($_POST['registro2'])) {
        $Id_mtro = $_POST['Id_mtro'];
        $Nombre = $_POST['Nombre'];
        $Especialidad = $_POST['Especialidad'];

        $insertarDatosM = "INSERT INTO Maestros VALUES('$Id_mtro','$Nombre','$Especialidad')";
        $ejecutarInsertar = mysqli_query($enlace, $insertarDatosM);
        if (!$ejecutarInsertar) {
            echo '<div class="message error">Error en la línea de SQL</div>';
        } else {
            echo '<div class="message success">Maestro registrado correctamente</div>';
        }
    }
    ?>
</div>
</body>
</html>