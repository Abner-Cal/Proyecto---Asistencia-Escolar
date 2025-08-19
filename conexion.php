<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$db="asistencia_escolar";

$conn = mysqli_connect($servidor,$usuario,$clave,$db, 3307);
if(!$conn){
    die("Error de conexion: ". mysqli_connect_error());
}
?>