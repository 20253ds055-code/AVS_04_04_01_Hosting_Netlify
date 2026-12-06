<?php
session_start();
if (isset($_SESSION["usuario_autenticado"]) && $_SESSION["usuario_autenticado"] === true) {
    header("Location: principalVista.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Aplicación Web</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: #f4f6f9; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; }
        .banner { width: 100%; background-color: #0d6efd; color: white; text-align: center; padding: 1.5rem 0; font-size: 1.8rem; font-weight: bold; position: fixed; top: 0; left: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
        .card { background: white; padding: 2.5rem; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin-top: 60px; }
        .card h2 { margin-bottom: 1.5rem; text-align: center; color: #333; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 0.4rem; color: #555; font-weight: bold; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; font-size: 1rem; }
        .btn { width: 100%; padding: 0.8rem; background: #0d6efd; color: white; border: none; border-radius: 4px; font-size: 1rem; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #0b5ed7; }
        .alert { background: #f8d7da; color: #842029; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.2rem; text-align: center; font-size: 0.9rem; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>
    <header class="banner">Aplicación Web</header>
    <main class="card">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($_GET["error"])): ?>
            <div class="alert">
                <?php 
                    if ($_GET["error"] == 1) echo "Usuario o contraseña incorrectos.";
                    elseif ($_GET["error"] == 2) echo "Debe iniciar sesión para acceder al sistema.";
                ?>
            </div>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Usuario o Correo:</label>
                <input type="text" name="usuario" required placeholder="Ej. admin" autocomplete="username">
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <button type="submit" class="btn">Ingresar al Sistema</button>
        </form>
    </main>
</body>
</html>
