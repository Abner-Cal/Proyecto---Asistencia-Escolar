<?php
include("conexion.php");
$result = mysqli_query($conn, "SELECT * FROM estudiantes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eaf5ea; 
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-panel {
            margin-top: 50px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
            background-color: #ffffff;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-custom {
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .btn-logout {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        h2.section-title {
            margin-bottom: 25px;
            font-weight: 600;
            color: #4caf50;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table-primary {
            background-color: #c8e6c9 !important;
        }
        .btn-success {
            background-color: #4caf50;
            border: none;
        }
        .btn-success:hover {
            background-color: #388e3c;
        }
        .btn-primary {
            background-color: #66bb6a;
            border: none;
        }
        .btn-primary:hover {
            background-color: #43a047;
        }
        .btn-warning {
            background-color: #ffb74d;
            border: none;
        }
        .btn-warning:hover {
            background-color: #ffa726;
        }
        .btn-danger {
            background-color: #e57373;
            border: none;
        }
        .btn-danger:hover {
            background-color: #ef5350;
        }
    </style>
</head>
<body>

<div class="container position-relative">

    <a href="proc_log.php" class="btn btn-outline-danger btn-logout">Regresar</a>

    <div class="card card-panel">
        <h2 class="section-title">Lista de Estudiantes</h2>

        <div class="d-flex justify-content-between mb-3">
            <a href="agreg_estud.php" class="btn btn-success btn-custom"> Agregar Estudiante</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Eliminar</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['ID']; ?></td>
                        <td><?= $row['Nombre']; ?></td>
                        <td><?= $row['Apellido']; ?></td>
                        <td><?= $row['Grado']; ?></td>
                        <td><?= $row['Sección']; ?></td>
                        <td><a href="borrar_estud.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger">Eliminar</a></td>
                        <td><a href="editar_estud.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">Editar</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <a href="registrar_estud.php" class="btn btn-primary btn-custom">Registrar Asistencias</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

