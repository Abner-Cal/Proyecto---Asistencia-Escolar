<?php
include("conexion.php");

$id = $_GET['id']; 


mysqli_query($conn, "DELETE FROM asistencia WHERE ID_estud = $id");

mysqli_query($conn, "DELETE FROM estudiantes WHERE ID = $id");

header("Location: adm_estud.php");
exit;
?>
