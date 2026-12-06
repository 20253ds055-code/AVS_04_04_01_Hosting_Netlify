<?php
session_start();
require_once "conexion/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario  = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $query = "SELECT u.id_u, u.clave_u, u.correo_u, u.contra_u, u.perfil_id, u.foto_u, p.descripcion AS rol 
              FROM usuarios u 
              INNER JOIN perfil p ON u.perfil_id = p.id_perfil 
              WHERE u.clave_u = ? OR u.correo_u = ? LIMIT 1";

    if ($stmt = $conexion->prepare($query)) {
        $stmt->bind_param("ss", $usuario, $usuario);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $fila = $res->fetch_assoc();
            if ($password === $fila["contra_u"]) {
                $_SESSION["usuario_autenticado"] = true;
                $_SESSION["id_u"]     = (int)$fila["id_u"];
                $_SESSION["clave_u"]  = $fila["clave_u"];
                $_SESSION["rol"]      = $fila["rol"];
                $_SESSION["foto_u"]   = !empty($fila["foto_u"]) ? $fila["foto_u"] : "default.png";

                header("Location: principalVista.php");
                exit();
            }
        }
        header("Location: index.php?error=1");
        exit();
    }
}
header("Location: index.php");
exit();
?>
