<?php
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

  $nombre = trim($_POST['nombre']); 
  $correo = trim($_POST['correo']); 

  // ✅ LIMPIAR contraseña antes de hashear
  $password_clean = trim($_POST['password']); 
  $password = password_hash($password_clean, PASSWORD_DEFAULT); 

  $sql = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, 'usuario')"; 

  $stmt = $conn->prepare($sql); 
  $stmt->bind_param("sss", $nombre, $correo, $password); 

  if ($stmt->execute()) { 
    echo "Usuario registrado correctamente"; 
  } else { 
    echo "Error al registrar"; 
  } 
}
?>