<?php
session_start();

// 🔹 Configuración de conexión a la base de datos
$host = "localhost";
$user = "root";      // Tu usuario de MySQL
$pass = "";          // Tu contraseña de MySQL (deja vacío si usas XAMPP)
$dbname = "barberconnect";

$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexión
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}

// 🔹 Capturar datos del formulario
$nombre = trim($_POST['nombre']);
$usuario = trim($_POST['usuario']);
$email = trim($_POST['email']);
$rol = trim($_POST['rol']);
$password = trim($_POST['password']);
$confirmar = trim($_POST['confirmar']);

// 🔹 Validar contraseñas
if ($password !== $confirmar) {
  echo "<script>alert('Las contraseñas no coinciden'); window.history.back();</script>";
  exit();
}

// 🔹 Validar si el usuario o correo ya existen
$check = $conn->prepare("SELECT id FROM usuarios WHERE usuario=? OR email=?");
$check->bind_param("ss", $usuario, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
  echo "<script>alert('El usuario o correo ya están registrados'); window.history.back();</script>";
  exit();
}

// 🔹 Encriptar la contraseña
$hash = password_hash($password, PASSWORD_BCRYPT);

// 🔹 Insertar nuevo usuario
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, email, rol, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nombre, $usuario, $email, $rol, $hash);

if ($stmt->execute()) {
  echo "<script>
          alert('Registro exitoso. ¡Bienvenido a BarberConnect!');
          window.location='login.php';
        </script>";
} else {
  echo "<script>alert('Error al registrar usuario.'); window.history.back();</script>";
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
