<?php
session_start();
require_once "../conexion/conexion.php";

if (!isset($_SESSION["usuario_autenticado"]) || $_SESSION["usuario_autenticado"] !== true) {
    header("Location: ../index.php?error=2");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["foto_perfil"])) {
    $archivo     = $_FILES["foto_perfil"];
    $extension   = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
    $permitidas  = ["jpg", "jpeg", "png", "webp"];

    if ($archivo["error"] === UPLOAD_ERR_OK && in_array($extension, $permitidas)) {
        $idUsuario   = (int)$_SESSION["id_u"];
        $nuevoNombre = "user_" . $idUsuario . "_" . time() . "." . $extension;
        $destino     = __DIR__ . "/fotos/" . $nuevoNombre;

        if (move_uploaded_file($archivo["tmp_name"], $destino)) {
            $stmt = $conexion->prepare("UPDATE usuarios SET foto_u = ? WHERE id_u = ?");
            $stmt->bind_param("si", $nuevoNombre, $idUsuario);
            $stmt->execute();
            $stmt->close();

            $_SESSION["foto_u"] = $nuevoNombre;
            header("Location: ../principalVista.php?status=success");
            exit();
        }
    }
}
header("Location: ../principalVista.php?status=error");
exit();
?>
