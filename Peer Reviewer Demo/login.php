<?php
// DEMO: código vulnerable a propósito para probar el Peer Reviewer Assistant.
// No usar en producción.

$conn = new mysqli("localhost", "root", "admin123", "demo");

$user = $_GET['user'];
$pass = $_GET['pass'];

// SQL Injection: la entrada del usuario se concatena directo en la consulta
$query = "SELECT * FROM users WHERE username = '" . $user . "' AND password = '" . $pass . "'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    // XSS: se imprime la entrada del usuario sin escaparla
    echo "Bienvenido, " . $user;
} else {
    echo "Usuario o contraseña incorrectos";
}
?>
