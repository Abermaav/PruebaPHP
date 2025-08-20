<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "Uni";
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de proyectos</title>
    <style>
        body {
            background-image: url("img/fondo.png");
            font-family: 'Arial', sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-image: url("img/fondoC.png");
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
            margin-bottom: 15px;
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
        .buttons a {
            background-color: #194b6e;
            color: white;
            padding: 10px 30px;
            text-align: center;
            border-radius: 4px;
            font-size: 16px;
            text-decoration: none;

        }
        .select-wrapper {
            position: relative;
            width: 100%
        }
        .select-wrapper::after {
            content: "▾";
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            pointer-events: none;
            font-size: 18px;
            color: #555;
        }

        select {
            appearance: none;
            width: 100%;
            padding: 10px;
            padding-right: 35px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            background-color: white;
            color: #333;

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
    <h2>Registro de proyectos</h2>
    <form action="#" method="post">

        <label for="nom_proyecto">Nombre del Proyecto:</label>
        <div class="input-icon">
            <img src="img/especialidad.png" alt="proyecto Icono">
            <input type="text" id="nom_proyecto" name="nom_proyecto" placeholder="Ingrese el nombre del proyecto a registrar" required>
        </div>

        <label for="descripcion">Descripción:</label>
        <div class="input-icon">
            <img src="img/descripcion.png" alt="descripcion Icono">
            <input type="text" id="descripcion" name="descripcion" placeholder="Ingrese la descripción del proyecto" required>
        </div>

        <label for="estado_proyecto">Estado proyecto:</label>
        <div class="select-wrapper">
            <select name="estado_proyecto" required>
                <option value="">Seleccione estado</option>
                <option value="No iniciado">No iniciado</option>
                <option value="En curso">En curso</option>
                <option value="Finalizado">Finalizado</option>
            </select>
        </div>

        <div class="buttons">
            <a href="Menu.php"> Regresar</a>
            <input type="submit" name="registro" value="Registrar">
            <input type="reset" value="Limpiar">
        </div>
    </form>

    <?php
    if (isset($_POST['registro'])) {
        $nom_proyecto = $_POST['nom_proyecto'];
        $descripcion = $_POST['descripcion'];
        $estado_proyecto= $_POST['estado_proyecto'];

        $sql = "INSERT INTO proyectos (nom_proyecto, descripcion, estado_proyecto) VALUES ('$nom_proyecto', '$descripcion', '$estado_proyecto')";
         $resultado = mysqli_query($enlace, $sql);

        if ($resultado) {
            echo '<div class="message success"> registrado correctamente</div>';
        } else {
            echo '<div class="message error">Error al registrar </div>';
        }
    }
    ?>
</div>
</body>
</html>
