<?php
// procesar_registro.php
include("conexion.php");

// Verificar si se enviaron datos del formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $telefono = trim($_POST["telefono"]);
    $password = $_POST["password"];
    $rol = "cliente"; // valor por defecto (puedes cambiarlo si tienes roles de barbero/admin)

    // Verificar si el correo ya existe
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('⚠️ El correo ya está registrado'); window.location.href='register.php';</script>";
        exit;
    }

    // Cifrar la contraseña
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Insertar el nuevo usuario
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password_hash, role, is_active, created_at) 
                            VALUES (?, ?, ?, ?, ?, 1, NOW())");
    $stmt->bind_param("sssss", $nombre, $email, $telefono, $password_hash, $rol);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registro exitoso, ahora puedes iniciar sesión'); window.location.href='Login.php';</script>";
    } else {
        echo "<script>alert('❌ Error al registrar el usuario'); window.location.href='register.php';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
