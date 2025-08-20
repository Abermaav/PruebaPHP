<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "Uni";
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);


$queryConv = mysqli_query($enlace, "SELECT id_convocatoria, programa FROM convocatorias");
$queryProj = mysqli_query($enlace, "SELECT id_proyecto, nom_proyecto FROM proyectos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Solicitudes</title>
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
            margin-top: 15px;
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

        .select-wrapper {
            position: relative;
            width: 100%;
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
    <h2>Registro de Solicitudes</h2>
    <form action="#" method="post">
        <div class="select-wrapper">
            <label for="id_convocatoria">Convocatoria:</label>
            <select name="id_convocatoria" required>
                <option value="">Seleccione una convocatoria</option>
                <?php while($fila = mysqli_fetch_assoc($queryConv)) { ?>
                    <option value="<?php echo $fila['id_convocatoria']; ?>">
                        <?php echo $fila['programa']; ?> (ID <?php echo $fila['id_convocatoria']; ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="select-wrapper">
            <label for="id_proyecto">Proyecto:</label>
            <select name="id_proyecto" required>
                <option value="">Seleccione un proyecto</option>
                <?php while($fila = mysqli_fetch_assoc($queryProj)) { ?>
                    <option value="<?php echo $fila['id_proyecto']; ?>">
                        <?php echo $fila['nom_proyecto']; ?> (ID <?php echo $fila['id_proyecto']; ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="select-wrapper">
            <label for="estado_solicitud">Estado de la solicitud:</label>
            <select name="estado_solicitud" required>
                <option value="">Seleccione estado</option>
                <option value="Presentada">Presentada</option>
                <option value="En evaluación">En evaluación</option>
                <option value="Aprobada">Aprobada</option>
                <option value="Rechazada">Rechazada</option>
            </select>
        </div>

        <label for="f_resolucion">Fecha limite:</label>
        <div class="input-icon">
            <img src="img/fechaFin.png" alt="Fecha Icono">
            <input type="date" id="f_resolucion" name="f_resolucion" required>
        </div>


        <div class="buttons">
            <a href="Menu.php"> Regresar</a>
            <input type="submit" name="registro" value="Registrar">
            <input type="reset" value="Limpiar">
        </div>
    </form>

    <?php
    if (isset($_POST['registro'])) {
        $id_convocatoria = $_POST['id_convocatoria'];
        $id_proyecto = $_POST['id_proyecto'];
        $estado_solicitud = $_POST['estado_solicitud'];
        $f_resolucion = $_POST['f_resolucion'] ? "'".$_POST['f_resolucion']."'" : "NULL";

        $sql = "INSERT INTO solicitudes (id_convocatoria, id_proyecto, estado_solicitud, f_resolucion)
                VALUES ('$id_convocatoria', '$id_proyecto', '$estado_solicitud', $f_resolucion)";

        $resultado = mysqli_query($enlace, $sql);

        if ($resultado) {
            echo '<div class="message success">Solicitud registrada correctamente.</div>';
        } else {
            echo '<div class="message error">Error al registrar la solicitud.</div>';
        }
    }
    ?>
</div>
</body>
</html>