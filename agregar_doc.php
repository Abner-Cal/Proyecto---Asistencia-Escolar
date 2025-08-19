<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Docente</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eaf5ea;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-panel {
            max-width: 700px;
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
            margin-bottom: 25px;
        }
        .form-control {
            border-radius: 8px;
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
    <h4 class="card-title">Agregar Docente</h4>
    <form action="nuevo_doc.php" method="post" class="row g-3">
        <div class="col-md-3">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="Apellido" class="form-control" placeholder="Apellido" required>
        </div>
        <div class="col-md-3">
            <input type="email" name="Email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-md-3">
            <input type="tel" name="Teléfono" class="form-control" placeholder="Teléfono" required>
        </div>
        <div class="col-6">
            <input type="submit" value="Agregar" class="btn btn-success w-100 mt-3">
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

