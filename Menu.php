<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>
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
            max-width: 500px;
            max-height: 600px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            text-align: center;
            font-size: 32px;
            color: #2c3e50;

        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 30px;
            width: 250px;
        }

        .menu a {
            background-color: #194b6e;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            font-size: 30px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .menu a:hover {
            background-color: #bed1dd;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Bienvenido al Sistema de Registro</h1>
    <h2>Seleccione una opción para continuar:</h2>


<div class="menu">

    <a href="uniConv.php"> Registro de Convocatorias</a>
    <a href="uniProy.php"> Registro de Proyectos</a>
    <a href="uniSol.php">️ Registro de Solicitudes</a>
</div>

</div>

</body>
</html>
