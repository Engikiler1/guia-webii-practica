<?php
session_start();
require_once "config/database.php";

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($password, $usuario["password"])) {
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario"] = $usuario["email"];
        $_SESSION["nombre"] = $usuario["nombre"];

        header("Location: dashboard.php");
        exit;
    } else {
        $mensaje_error = "Credenciales inválidas. Verifica el correo y la contraseña.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Iniciar sesión</h1>
      <p>Autenticación con PHP, sesiones y MySQL</p>
    </div>
  </header>

  <nav class="menu" aria-label="Menú principal">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="login.php">Iniciar sesión</a></li>
    </ul>
  </nav>

  <main class="contenedor">
    <section class="seccion formulario-login">
      <h2>Acceso al sistema</h2>

      <?php if ($mensaje_error !== ""): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($mensaje_error); ?></p>
      <?php endif; ?>

      <form action="login.php" method="post" class="formulario">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" placeholder="admin@correo.com" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="123456" required>

        <button type="submit">Ingresar</button>
      </form>

      <p class="ayuda">
        Usuario de prueba: admin@correo.com <br>
        Contraseña de prueba: 123456
      </p>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
