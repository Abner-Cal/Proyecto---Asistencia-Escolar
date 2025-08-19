<?php
if(isset($_POST['submit'])){
  include("conexion.php");
  $nombre = $_POST['nombre'];
  $apellido = $_POST['apellido'];
  $email = $_POST['email'];
  $telefono = $_POST['teléfono'];
  $sql = "INSERT INTO docentes(nombre,apellido,email,teléfono) VALUES('$nombre','$apellido','$email','$telefono')";
  mysqli_query($conn,$sql);
  header("Location: adm_docentes.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Docente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #eaf5ea;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-panel {
        margin-top: 60px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.1);
        background-color: #ffffff;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    .card-header {
        background-color: #4caf50;
        color: #fff;
        font-weight: 600;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }
    .form-control {
        border-radius: 8px;
    }
    .btn-success {
        border-radius: 8px;
        background-color: #66bb6a;
        border: none;
    }
    .btn-success:hover {
        background-color: #43a047;
    }
    h4 {
        margin: 0;
    }
  </style>
</head>
<body>

<div class="card card-panel">
  <div class="card-header">
    <h4>Agregar Docente</h4>
  </div>
  <div class="card-body">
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
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="teléfono" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-success w-100">Guardar</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

