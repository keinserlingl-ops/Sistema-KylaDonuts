<?php
session_start();
include 'conexion.php';

// 1. Verificar que el usuario tenga una sesión activa
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = (int)$_SESSION['usuario_id'];

// 2. Comprobar si se enviaron los datos por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Capturamos los datos del formulario
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $gender   = $_POST['gender'];

    // Validaciones básicas de seguridad
    if (empty($fullname) || empty($email) || empty($phone)) {
        header("Location: dashboard.php?error=campos_vacios#perfil");
        exit();
    }

    // 3. Preparar la consulta SQL de actualización
    // Nota: El 'username' no se incluye porque en tu diseño es "no editable"
    $sql_update = "UPDATE usuarios SET fullname = ?, email = ?, phone = ?, gender = ? WHERE id = ?";
    
    $stmt = mysqli_prepare($conexion, $sql_update);

    if ($stmt) {
        // "ssssi" indica: string, string, string, string, integer
        mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $email, $phone, $gender, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            // Actualización exitosa
            // También actualizamos la variable de sesión del nombre para que el saludo cambie de inmediato
            $_SESSION['fullname'] = $fullname;
            
            header("Location: dashboard.php?actualizado=1#perfil");
        } else {
            // Error al ejecutar (ej: email duplicado)
            header("Location: dashboard.php?error=db_error#perfil");
        }
        
        mysqli_stmt_close($stmt);
    } else {
        header("Location: dashboard.php?error=stmt_error#perfil");
    }

    mysqli_close($conexion);
} else {
    // Si alguien intenta entrar a este archivo directamente sin el formulario
    header("Location: dashboard.php");
    exit();
}
?>