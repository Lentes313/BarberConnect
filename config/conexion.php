<?php
// conexion.php
$host = "127.0.0.1";      // servidor MySQL
$user = "root";           // usuario MySQL (ajústalo si tienes otro)
$pass = "Lentes25050";               // contraseña MySQL
$dbname = "barber2.0";  // nombre de tu base de datos

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        die(" Error de conexión: " . $conn->connect_error);
    }
    // echo " Conexion exitosa"; // puedes descomentar esto para probar
} catch (Exception $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}
?>
