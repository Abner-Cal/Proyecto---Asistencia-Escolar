<?php
include("conexion.php");

$fecha_seleccionada = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');

if(isset($_POST['estudiantes'])){
    foreach($_POST['estudiantes'] as $id_estud){
        $estado = $_POST['estado_'.$id_estud];

        $check = mysqli_query($conn, "SELECT * FROM asistencia WHERE ID_estud = $id_estud AND Fecha = '$fecha_seleccionada'");
        if(mysqli_num_rows($check) > 0){
            
            mysqli_query($conn, "UPDATE asistencia SET Estado='$estado' WHERE ID_estud=$id_estud AND Fecha='$fecha_seleccionada'");
        } else {
            
            mysqli_query($conn, "INSERT INTO asistencia (ID_estud, Estado, Fecha) VALUES ($id_estud,'$estado','$fecha_seleccionada')");
        }
    }
    echo "<script>alert('Asistencias registradas correctamente');</script>";
}

$result = mysqli_query($conn, "SELECT * FROM estudiantes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Asistencia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background-color: #eaf5ea; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
}
.card-custom { 
    margin-top: 50px; 
    padding: 30px; 
    border-radius: 12px; 
    box-shadow: 0 6px 20px rgba(0,0,0,0.1); 
    background-color: #ffffff; 
}
.table th, .table td { vertical-align: middle; }
h3 { color: #4caf50; font-weight: 600; margin-bottom: 25px; }
.form-control, .form-select { border-radius: 8px; }
.btn-success { background-color: #4caf50; border-radius: 8px; font-weight: 500; }
.btn-success:hover { background-color: #388e3c; }
</style>
</head>
<body>
<div class="container">
    <div class="card card-custom">
        <h3>Registrar Asistencia</h3>

        <form method="post">
            <div class="mb-3">
                <label for="fecha" class="form-label">Seleccionar Fecha:</label>
                <input type="date" id="fecha" name="fecha" class="form-control" value="<?= $fecha_seleccionada; ?>" required>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>Seleccionar</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $id_estud = $row['ID'];
                        ?>
                        <tr>
                            <td><input type="checkbox" name="estudiantes[]" value="<?= $id_estud; ?>" checked></td>
                            <td><?= $row['Nombre']; ?></td>
                            <td><?= $row['Apellido']; ?></td>
                            <td><?= $row['Grado']; ?></td>
                            <td><?= $row['Sección']; ?></td>
                            <td>
                                <select name="estado_<?= $id_estud; ?>" class="form-select">
                                    <option value="Presente">Presente</option>
                                    <option value="Ausente">Ausente</option>
                                    <option value="Excusa">Excusa</option>
                                </select>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-success w-100">Guardar Asistencia</button>
        </form>

        <div class="d-flex justify-content-between mt-3">
            <a href="filtro_fecha.php" class="btn btn-success">Buscar asistencias</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

