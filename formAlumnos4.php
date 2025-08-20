<?php
$servidor ="localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "Ceti_Abril";
$enlace= mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Formulario Concentradora</title>
    </head>
    <body>
    <form action="#" name="concentradora" method="post">
        <input type="text" name="Id_con" placeholder="Id_con">
        <input type="text" name="Id_alumno" placeholder="Id_alumno">
        <input type="text" name="Id_mtro" placeholder="Id_mtro">
        <input type="text" name="Id_materia" placeholder="Id_materia">
        <input  type="submit" name="registro4">
        <input type="reset">
    </form>
    </body>
    </html>

<?php
if(isset($_POST['registro4'])){
    $Id_con = $_POST['Id_con'];
    $Id_alumno = $_POST['Id_alumno'];
    $Id_mtro = $_POST['Id_mtro'];
    $Id_materia = $_POST['Id_materia'];

    $insertarDatosCon = "INSERT INTO Concentradora VALUES('$Id_con','$Id_mtro','$Id_alumno','$Id_materia')";
    $ejecutarInsertar4 = mysqli_query($enlace, $insertarDatosCon);
    if(!$ejecutarInsertar4){
        echo"Error en la linea de sql";
    }
}
