<?php
include("conexion.php");

// Fecha seleccionada para filtrar
$fecha_filtrar = isset($_POST['fecha']) ? $_POST['fecha'] : '';

// Traer asistencias del día seleccionado
$asistencias = [];
if($fecha_filtrar){
    $sql = "SELECT e.ID, e.Nombre, e.Apellido, e.Grado, e.Sección, a.Estado, a.Fecha
            FROM estudiantes e
            LEFT JOIN asistencia a ON e.ID = a.ID_estud AND a.Fecha = '$fecha_filtrar'";
    $res = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($res)){
        $asistencias[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Filtrar Asistencias por Fecha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background-color: #eaf5ea; 
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; 
}
.card-custom { 
    margin: 30px auto; 
    padding: 30px; 
    border-radius: 12px; 
    box-shadow: 0 6px 20px rgba(0,0,0,0.1); 
    background-color: #ffffff; 
    max-width: 900px;
}
h3 { color: #4caf50; font-weight: 600; margin-bottom: 25px; }
.table th, .table td { vertical-align: middle; }
.btn-primary { background-color: #4caf50; border-radius: 8px; font-weight: 500; }
.btn-primary:hover { background-color: #388e3c; }
</style>
</head>
<body>
<div class="container">
    <div class="card card-custom">
        <h3>Filtrar Asistencias por Fecha</h3>

        <form method="post" class="mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-auto">
                    <label for="fecha" class="col-form-label">Seleccionar Fecha:</label>
                </div>
                <div class="col-auto">
                    <input type="date" id="fecha" name="fecha" class="form-control" value="<?= $fecha_filtrar ?: date('Y-m-d'); ?>" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
            </div>
        </form>

        <?php if($fecha_filtrar): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($asistencias as $a): ?>
                    <tr>
                        <td><?= $a['Nombre']; ?></td>
                        <td><?= $a['Apellido']; ?></td>
                        <td><?= $a['Grado']; ?></td>
                        <td><?= $a['Sección']; ?></td>
                        <td><?= $a['Estado'] ?: 'Sin registrar'; ?></td>
                        <td><?= $a['Fecha'] ?: '---'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
