<?php
include("conexion.php");
$id=$_POST['id'];
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$grado=$_POST['grado'];
$seccion=$_POST['seccion'];
$sql="UPDATE estudiantes SET nombre='$nombre', apellido='$apellido', grado='$grado', Sección='$seccion' WHERE id=$id";
mysqli_query($conn,$sql);
header("Location: adm_estud.php");
?>