<?php
session_start();
include 'conexion.php';

// 1. Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

// Forzar que el ID sea un entero para mayor seguridad
$user_id = (int)$_SESSION['usuario_id'];

// 2. Obtener datos con Sentencias Preparadas (Más seguro)
$stmt = mysqli_prepare($conexion, "SELECT * FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result_user = mysqli_stmt_get_result($stmt);

if ($user_data = mysqli_fetch_assoc($result_user)) {
    // Usuario encontrado, continuamos...
} else {
    session_destroy();
    header("Location: login.html?error=sesion_invalida");
    exit();
}

// 3. Lista de productos (Simulación de base de datos)
$productos = [
    ['nombre' => 'Mini Donas', 'precio' => 2.0, 'imagen' => '🍩'],
    ['nombre' => 'Alfajores', 'precio' => 2.0, 'imagen' => '🍪'],
    ['nombre' => 'Mini Cookies', 'precio' => 2.5, 'imagen' => '🍪'],
    ['nombre' => 'Mini Cupcakes', 'precio' => 2.5, 'imagen' => '🧁'],
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Kyla Donut's</title>
    <link rel="stylesheet" href="diseño_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="sidebar">
        <div class="brand">Kyla Donut's</div>
        <a href="#" class="nav-link active">Panel Principal</a>
        <a href="#productos" class="nav-link">Productos</a>
        <a href="#perfil" class="nav-link">Mi Perfil</a>
        <a href="logout.php" class="nav-link logout">Cerrar Sesión</a>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="welcome-text">
                <h1>¡Bienvenido, <em><?php echo htmlspecialchars($user_data['fullname']); ?></em>!</h1>
                <p>Gestiona tus pedidos y actualiza tu información personal.</p>
            </div>
        </div>

        <?php if (isset($_GET['actualizado'])): ?>
            <div class="alert alert-success" style="display: block;">✨ Perfil actualizado correctamente.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-error" style="display: block;">❌ Hubo un error al actualizar los datos.</div>
        <?php endif; ?>

        <div id="productos">
            <h2 class="section-title">Nuestras Delicias</h2>
            <div class="product-grid">
                <?php foreach ($productos as $prod): ?>
                    <div class="product-card">
                        <span class="product-icon"><?php echo $prod['imagen']; ?></span>
                        <div class="product-name"><?php echo htmlspecialchars($prod['nombre']); ?></div>
                        <div class="product-price">$<?php echo number_format($prod['precio'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="perfil">
            <h2 class="section-title">Configuración de la Cuenta</h2>
            <div class="profile-container">
                <form action="actualizar_perfil.php" method="POST">
                    <div class="input-group">
                        <label>Usuario</label>
                        <input type="text" value="<?php echo htmlspecialchars($user_data['username'] ?? 'No definido'); ?>" disabled style="background-color: #f0f0f0; color: #888; cursor: not-allowed;">
                    </div>

                    <div class="input-group">
                        <label for="fullname">Nombre Completo</label>
                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user_data['fullname']); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="phone">Teléfono de Contacto</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>" placeholder="Ej: 04121234567" required>
                    </div>

                    <div class="input-group">
                        <label for="gender">Género</label>
                        <select id="gender" name="gender" required>
                            <option value="femenino" <?php echo ($user_data['gender'] == 'femenino') ? 'selected' : ''; ?>>Femenino</option>
                            <option value="masculino" <?php echo ($user_data['gender'] == 'masculino') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="prefiero_no_decirlo" <?php echo ($user_data['gender'] == 'prefiero_no_decirlo') ? 'selected' : ''; ?>>Prefiero no decirlo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-save">Actualizar Información</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>