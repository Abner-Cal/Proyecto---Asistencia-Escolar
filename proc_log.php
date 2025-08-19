<?php
$conexion = mysqli_connect("localhost", "root", "", "asistencia_escolar", 3307); 
$usuario = $_POST['usuario']; 
$contrasena = $_POST['contrasena']; 

$sql = "SELECT u.usuario, r.nombre_rol
        FROM usuarios u 
        INNER JOIN roles r ON u.rol_id = r.ID
        WHERE u.usuario = '$usuario' AND u.contraseña = '$contrasena'"; 
$resultado = mysqli_query($conexion, $sql); 

if(mysqli_num_rows($resultado) > 0) {
    $filas = mysqli_fetch_assoc($resultado); 
    $nombre = $filas['usuario']; 
    $rol = $filas['nombre_rol']; 
} else {
    echo "<div style='margin:50px; font-family:sans-serif;'>Usuario o contraseña incorrectos</div>"; 
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de <?php echo ucfirst($rol); ?></title>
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
        .panel-btn {
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-primary {
            background-color: #4caf50;
            border: none;
        }
        .btn-primary:hover {
            background-color: #388e3c;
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
    </style>
</head>
<body>

<div class="container position-relative">
    
    <a href="validar_login.php" class="btn btn-outline-danger btn-logout">Cerrar Sesión</a>

<?php if($rol == 'admin'): ?>

    <div class="card card-panel">
        <h2 class="section-title">Administración de Docentes</h2>
        <form action="adm_docentes.php" method="post" class="mb-4">
            <button type="submit" class="btn btn-primary w-100 panel-btn">Docentes</button>
        </form>

        <h2 class="section-title">Administración de Estudiantes</h2>
        <form action="adm_estud.php" method="post">
            <button type="submit" class="btn btn-success w-100 panel-btn">Estudiantes</button>
        </form>
    </div>

<?php elseif($rol == 'docente'): ?>

    <div class="card card-panel">
        <h2 class="section-title">Panel de Docente: <?php echo $nombre; ?></h2>

        <?php
        $result = mysqli_query($conexion,"SELECT * FROM estudiantes");
        ?>

        <div class="d-flex justify-content-between mb-3 mt-3">
            <a href="agreg_estud.php" class="btn btn-success">Agregar Estudiante</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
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
                <?php while($row=mysqli_fetch_assoc($result)): ?>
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
    </div>

<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



