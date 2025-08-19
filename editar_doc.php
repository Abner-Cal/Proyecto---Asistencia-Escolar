<?php
include("conexion.php");
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM docentes WHERE ID=$id");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Docente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #eaf5f7; 
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-panel {
        max-width: 600px;
        margin: 60px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.1);
        background-color: #ffffff;
    }
    .card-header {
        background-color: #17a2b8; 
        color: #fff;
        font-weight: 600;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }
    .form-control {
        border-radius: 8px;
    }
    .btn-primary {
        border-radius: 8px;
        background-color: #0d6efd;
        border: none;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
    }
    h4 { margin: 0; }
  </style>
</head>
<body>

<div class="card card-panel">
  <div class="card-header">
    <h4>Editar Docente</h4>
  </div>
  <div class="card-body">
    <form action="mod_doc.php" method="post">
      <input type="hidden" name="id" value="<?= $row['ID']; ?>">

      <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" value="<?= $row['Nombre']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Apellido</label>
        <input type="text" name="apellido" value="<?= $row['Apellido']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= $row['Email']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="teléfono" value="<?= $row['Teléfono']; ?>" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Actualizar</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

