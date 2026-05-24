<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: usuarios.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, nombre, email FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header("Location: usuarios.php");
    exit;
}

$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nombre === "" || $email === "") {
        $mensaje_error = "El nombre y el correo son obligatorios.";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $id]);

            header("Location: usuarios.php");
            exit;
        } catch (PDOException $e) {
            $mensaje_error = "No se pudo actualizar el usuario. Verifica que el correo no esté repetido.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar usuario - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Editar usuario</h1>
      <p>Actualización de registros en MySQL</p>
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
      <h2>Actualizar usuario</h2>

      <?php if ($mensaje_error !== ""): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($mensaje_error); ?></p>
      <?php endif; ?>

      <form action="editar_usuario.php?id=<?php echo htmlspecialchars($id); ?>" method="post" class="formulario">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario["nombre"]); ?>" required>

        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario["email"]); ?>" required>

        <button type="submit">Actualizar</button>
      </form>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
