<?php
include(__DIR__ . "/config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $error = "";

    $stmt = $conn->prepare("SELECT id, full_name, password_hash, role, is_active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($row["is_active"] == 0) {
            $error = "🚫 Cuenta inactiva, contacta al administrador";
        } elseif (!password_verify($password, $row["password_hash"])) {
            $error = "❌ Contraseña incorrecta";
        } else {
            // Login exitoso
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["user_name"] = $row["full_name"];
            $_SESSION["user_role"] = $row["role"];

            switch ($row["role"]) {
                case "admin": header("Location: adm/panel_admin.php"); break;
                case "barbero": header("Location: panel_barbero.php"); break;
                default: header("Location: index.php"); break;
            }
            exit;
        }
    } else {
        $error = "⚠️ No se encontró una cuenta con ese correo";
    }

    // Si hay error, mostrar y redirigir
    if ($error) {
        echo "<script>alert('$error'); window.location.href='Login.php';</script>";
        exit;
    }
}
$conn->close();
?>