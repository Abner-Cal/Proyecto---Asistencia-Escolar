<?php
if(isset($_POST['submit'])){
  include("conexion.php");
  $nombre=$_POST['nombre'];
  $apellido=$_POST['apellido'];
  $grado=$_POST['grado'];
  $seccion=$_POST['seccion'];
  $sql="INSERT INTO estudiantes (nombre,apellido,grado,Sección) VALUES('$nombre','$apellido','$grado','$seccion')";
  mysqli_query($conn,$sql);
  header("Location: adm_estud.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Estudiante</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #eaf5ea;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-panel {
        max-width: 600px;
        margin: 80px auto;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        background-color: #ffffff;
    }
    h4.card-title {
        color: #4caf50;
        font-weight: 600;
        text-align: center;
    }
    .btn-success {
        background-color: #4caf50;
        border: none;
        border-radius: 8px;
    }
    .btn-success:hover {
        background-color: #388e3c;
    }
    .form-label {
        font-weight: 500;
    }
  </style>
</head>
<body>

<div class="card card-panel">
    <h4 class="card-title mb-4">Agregar Estudiante</h4>
    <form action="" method="post">
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Apellido</label>
          <input type="text" name="apellido" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Grado</label>
          <input type="text" name="grado" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Sección</label>
          <input type="text" name="seccion" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success w-100">Guardar</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
