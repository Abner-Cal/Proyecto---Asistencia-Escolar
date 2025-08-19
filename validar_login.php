<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eaf5ea; 
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #4caf50; 
            font-weight: 700;
        }
        h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #388e3c; 
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-custom {
            background-color: #4caf50; 
            color: white;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-custom:hover {
            background-color: #388e3c; 
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h1>Instituto Privado Mixto Los Pinos</h1>
    <h3>INICIAR SESIÓN</h3>
    <form action="proc_log.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="contrasena" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-custom w-100">Entrar</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

