<?php
include("conexion.php");
$result = mysqli_query($conn,"SELECT * FROM docentes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Docentes</title>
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
        }
        .btn-custom {
            margin-bottom: 15px;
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
        .btn-success {
            background-color: #66bb6a;
            border: none;
        }
        .btn-success:hover {
            background-color: #43a047;
        }
        .btn-warning {
            border-radius: 6px;
        }
        .btn-danger {
            border-radius: 6px;
        }
        .table-info {
            background-color: #c8e6c9 !important;
        }
    </style>
</head>
<body>

<div class="container position-relative">

    <a href="proc_log.php" class="btn btn-outline-danger btn-logout">Regresar</a>

    <div class="card card-panel">
        <h2 class="section-title">Lista de Docentes</h2>

        <div class="d-flex justify-content-between mb-3">
            <a href="agreg_doc.php" class="btn btn-success btn-custom"> Agregar Docente</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Eliminar</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row=mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['ID']; ?></td>
                        <td><?= $row['Nombre']; ?></td>
                        <td><?= $row['Apellido']; ?></td>
                        <td><?= $row['Email']; ?></td>
                        <td><?= $row['Teléfono']; ?></td>
                        <td><a href="borrar_doc.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger">Eliminar</a></td>
                        <td><a href="editar_doc.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">Editar</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



