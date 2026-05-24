<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($nombre === "" || $email === "" || $password === "") {
        $mensaje_error = "Todos los campos son obligatorios.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $hash]);

            header("Location: usuarios.php");
            exit;
        } catch (PDOException $e) {
            $mensaje_error = "No se pudo crear el usuario. Verifica que el correo no esté repetido.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear usuario - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Crear usuario</h1>
      <p>Registro de nuevos usuarios en MySQL</p>
    </div>
  </header>

  <nav class="menu" aria-label="Menú principal">
    <ul>
      <li><a href="usuarios.php">Volver a usuarios</a></li>
      <li><a href="logout.php">Cerrar sesión</a></li>
    </ul>
  </nav>

  <main class="contenedor">
    <section class="seccion formulario-login">
      <h2>Nuevo usuario</h2>

      <?php if ($mensaje_error !== ""): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($mensaje_error); ?></p>
      <?php endif; ?>

      <form action="crear_usuario.php" method="post" class="formulario">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Guardar</button>
      </form>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
