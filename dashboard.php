<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Dashboard</h1>
      <p>Página privada protegida con sesión PHP</p>
    </div>
  </header>

  <nav class="menu" aria-label="Menú principal">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="usuarios.php">Usuarios</a></li>
      <li><a href="logout.php">Cerrar sesión</a></li>
    </ul>
  </nav>

  <main class="contenedor">
    <section class="seccion">
      <h2>Bienvenido</h2>
      <p>
        Has iniciado sesión correctamente como:
        <strong><?php echo htmlspecialchars($_SESSION["nombre"]); ?></strong>
      </p>
      <p>
        Esta página solo puede visualizarse si existe una sesión activa.
      </p>
      <a class="boton" href="usuarios.php">Gestionar usuarios</a>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
