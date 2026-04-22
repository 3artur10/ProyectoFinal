<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Parroquia</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 { color: #1c1e21; margin-bottom: 20px; }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #0056b3;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover { background-color: #0056b3; }
        .footer-link {
            margin-top: 20px;
            border-top: 1px solid #dddfe2;
            padding-top: 20px;
            font-size: 14px;
        }
        .footer-link a {
            color: #1877f2;
            text-decoration: none;
            font-weight: 600;
        }
        .msg { padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        .error { background: #ffebe8; color: #d93025; border: 1px solid #d93025; }
        .success { background: #e7f3ff; color: #1877f2; border: 1px solid #1877f2; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Crear Cuenta</h2>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = trim($_POST['username']);
            $pass = $_POST['password'];

            if(!empty($user) && !empty($pass)) {
                $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (username, password, rol) VALUES (?, ?, 'user')");
                try {
                    $stmt->execute([$user, $hashed_pass]);
                    echo "<div class='msg success'>¡Registro exitoso! Ya puedes iniciar sesión.</div>";
                } catch (Exception $e) {
                    echo "<div class='msg error'>El nombre de usuario ya está ocupado.</div>";
                }
            }
        }
        ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Nombre de usuario" required>
            <input type="password" name="password" placeholder="Nueva contraseña" required>
            <button type="submit">Registrarse</button>
        </form>

        <div class="footer-link">
            ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a>
        </div>
    </div>
</body>
</html>