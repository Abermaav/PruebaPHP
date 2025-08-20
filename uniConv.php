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
    <title>Registro de convocatorias</title>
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

        input[type="submit"],
        input[type="reset"] {
            padding: 10px 30px;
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
    <h2>Registro de Convocatorias</h2>
    <form action="#" method="post">

        <label for="Programa">Programa:</label>
        <div class="input-icon">
            <img src="img/carrera.png" alt="Programa Icono">
            <input type="text" id="programa" name="programa" placeholder="Ingrese el nombre del programa a registrar" required>
        </div>

        <label for="Fecha_limite">Fecha limite:</label>
        <div class="input-icon">
            <img src="img/fechaFin.png" alt="Fecha Icono">
            <input type="date" id="f_limite" name="f_limite" required>
        </div>

        <label for="URL_info">URL de información:</label>
        <div class="input-icon">
            <img src="img/url.png" alt="URL Icono">
            <input type="url" id="URL_info" name="URL_info" placeholder="Ingrese la URL de información" required>
        </div>

        <label for="Estado_convocatoria">Estado de la convocatoria:</label>
        <div class="select-wrapper">
            <select name="estado_convocatoria" required>
                <option value="">Seleccione estado</option>
                <option value="Abierta">Abierta</option>
                <option value="Cerrada">Cerrada</option>
                <option value="Cancelada">Cancelada</option>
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
    $programa = $_POST['programa'];
    $f_limite = $_POST['f_limite'];
    $URL_info = $_POST['URL_info'];
    $estado_convocatoria = $_POST['estado_convocatoria'];

    $sql = "INSERT INTO convocatorias (programa, f_limite, URL_info, estado_convocatoria) VALUES ('$programa', '$f_limite', '$URL_info', '$estado_convocatoria')";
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
