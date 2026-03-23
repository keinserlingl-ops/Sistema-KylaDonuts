<?php
include 'conexion.php';

// Verificamos que se hayan enviado los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura de datos y limpieza básica
    $fullname = mysqli_real_escape_string($conexion, $_POST['fullname']);
    $username = mysqli_real_escape_string($conexion, $_POST['username']);
    $gender   = mysqli_real_escape_string($conexion, $_POST['gender']);
    $phone    = mysqli_real_escape_string($conexion, $_POST['phone']);
    $email    = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    // Encriptamos la contraseña antes de guardarla
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Consulta SQL
    $sql = "INSERT INTO usuarios (fullname, username, gender, phone, email, password) 
            VALUES ('$fullname', '$username', '$gender', '$phone', '$email', '$password_hash')";

 if (mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('¡Registro exitoso!');
                window.location.href='exito.html';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }

    mysqli_close($conexion);
}
?>