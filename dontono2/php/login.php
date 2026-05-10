<?php 
session_start(); 
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $correo = trim($_POST['correo']); 
    $password = trim($_POST['password']); 

    $sql = "SELECT * FROM usuarios WHERE correo = ?"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("s", $correo); 
    $stmt->execute(); 
    $resultado = $stmt->get_result(); 

    $usuario = $resultado->fetch_assoc(); 

    if ($usuario) {

        // ✅ verificar contraseña
        echo "Ingresado: " . $password . "<br>";
        echo "Hash BD: " . $usuario['password'] . "<br>";
        var_dump(password_verify($password, $usuario['password']));
        exit();

        if (password_verify($password, $usuario['password'])) {

            $_SESSION['usuario_id'] = $usuario['usuarioID']; 
            $_SESSION['nombre'] = $usuario['nombre']; 
            $_SESSION['rol'] = $usuario['rol']; 

            if ($usuario['rol'] == 'admin') { 
                header("Location: ../admin/dashboard.php"); 
            } else { 
                header("Location: ../index.php"); 
            } 
            exit(); 

        } else {
            echo "❌ Contraseña incorrecta";
        }

    } else {
        echo "❌ Usuario no encontrado";
    }
}
?>