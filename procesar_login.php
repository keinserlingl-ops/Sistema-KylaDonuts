<?php
// 1. Iniciar la sesión para poder guardar los datos del usuario
session_start();

// 2. Incluir la conexión a la base de datos
include 'conexion.php';

// 3. Validar que los datos lleguen por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar datos del formulario
    $identificador = trim($_POST['identificador']); // Puede ser username o email
    $password = $_POST['password'];

    if (empty($identificador) || empty($password)) {
        header("Location: login.php?error=vacio");
        exit();
    }

    // 4. Consulta preparada para buscar al usuario
    // Buscamos coincidencia en la columna 'username' O en 'email'
    $sql = "SELECT id, username, password FROM usuarios WHERE username = ? OR email = ? LIMIT 1";
    
    $stmt = mysqli_prepare($conexion, $sql);
    
    if ($stmt) {
        // Vinculamos el identificador a ambos parámetros (s = string)
        mysqli_stmt_bind_param($stmt, "ss", $identificador, $identificador);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if ($usuario = mysqli_fetch_assoc($resultado)) {
            
            // 5. Verificar la contraseña
            // Usamos password_verify para comparar el texto plano con el hash de la BD
            if (password_verify($password, $usuario['password'])) {
                
                // ¡ÉXITO! Creamos las variables de sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['username'];

                // Redirigir al panel principal
                header("Location: dashboard.php");
                exit();
                
            } else {
                // Contraseña incorrecta
                header("Location: login.php?error=1");
                exit();
            }
        } else {
            // Usuario no encontrado
            header("Location: login.php?error=1");
            exit();
        }

        mysqli_stmt_close($stmt);
    }
} else {
    // Si alguien intenta entrar al archivo directamente sin el formulario
    header("Location: login.php");
    exit();
}

mysqli_close($conexion);
?>