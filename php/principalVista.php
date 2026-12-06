<?php
session_start();
if (!isset($_SESSION["usuario_autenticado"]) || $_SESSION["usuario_autenticado"] !== true) {
    header("Location: index.php?error=2");
    exit();
}

$nombreUsuario = $_SESSION["clave_u"];
$fotoUsuario   = $_SESSION["foto_u"];
$rutaFoto      = "usuario/fotos/" . $fotoUsuario;

if (!file_exists($rutaFoto) || empty($fotoUsuario)) {
    $rutaFoto = "usuario/fotos/default.png";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Aplicación Web</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: #fff; }
        .banner { background-color: #0d6efd; color: white; text-align: center; padding: 1.8rem 0; font-size: 1.9rem; font-weight: 500; }
        .navbar { background-color: #212529; display: flex; justify-content: space-between; align-items: center; padding: 0.65rem 3rem; color: #adb5bd; }
        .navbar a { color: white; text-decoration: none; margin-right: 1.8rem; font-size: 0.95rem; }
        .navbar a:hover { color: #0d6efd; }
        .navbar-right { display: flex; align-items: center; gap: 1.5rem; }
        .user-badge { display: flex; align-items: center; gap: 0.6rem; color: white; }
        .user-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid white; background: #ced4da; }
        .btn-logout { color: #0dcaf0 !important; }
        .content { flex: 1; padding: 3rem 4rem; max-width: 1200px; margin: 0 auto; width: 100%; }
        .module { margin-bottom: 2.5rem; }
        .module h2 { font-size: 1.2rem; margin-bottom: 0.6rem; color: #212529; text-transform: uppercase; }
        .module a { display: block; color: #0d6efd; text-decoration: none; font-size: 0.85rem; font-weight: bold; margin-bottom: 0.35rem; }
        .upload-box { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 1.5rem; max-width: 450px; margin-top: 2rem; }
        .upload-box h3 { font-size: 1.1rem; margin-bottom: 0.8rem; color: #333; }
        .btn-green { background: #198754; color: white; border: none; padding: 0.55rem 1.3rem; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 0.6rem; }
        .alert-success { background: #d1e7dd; color: #0f5132; padding: 0.6rem 1rem; border-radius: 4px; margin-bottom: 1.2rem; font-size: 0.9rem; }
        footer { background-color: #212529; color: #6c757d; text-align: center; padding: 0.8rem 0; font-size: 0.85rem; }
    </style>
</head>
<body>
    <header class="banner">Aplicación Web</header>
    <nav class="navbar">
        <div>
            <a href="principalVista.php">Usuarios</a>
            <a href="#">Clientes</a>
        </div>
        <div class="navbar-right">
            <div class="user-badge" title="Rol: <?php echo htmlspecialchars($_SESSION["rol"]); ?>">
                <img src="<?php echo htmlspecialchars($rutaFoto); ?>?v=<?php echo time(); ?>" alt="Avatar" class="user-avatar">
                <span>👤 <?php echo htmlspecialchars($nombreUsuario); ?></span>
            </div>
            <a href="logout.php" class="btn-logout">➔] Cerrar sesión</a>
        </div>
    </nav>
    <main class="content">
        <?php if (isset($_GET["status"]) && $_GET["status"] === "success"): ?>
            <div class="alert-success">✓ Foto de perfil actualizada correctamente en disco y base de datos.</div>
        <?php endif; ?>
        <section class="module">
            <h2>USUARIOS</h2>
            <a href="#">INSERTAR</a>
            <a href="#">MOSTRAR</a>
        </section>
        <section class="module">
            <h2>CLIENTES</h2>
            <a href="#">INSERTAR</a>
            <a href="#">MOSTRAR</a>
        </section>
        <section class="upload-box">
            <h3>Actualizar Foto de Perfil</h3>
            <form action="usuario/subir_foto.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="foto_perfil" accept="image/png, image/jpeg, image/webp" required>
                <br>
                <button type="submit" class="btn-green">Subir e Instalar Foto</button>
            </form>
        </section>
    </main>
    <footer>Footer</footer>
</body>
</html>
