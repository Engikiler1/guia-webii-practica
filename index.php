<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Sitio Web - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Mi Sitio Web</h1>
      <p>Proyecto de práctica - Ingeniería Web II</p>
    </div>
  </header>

  <nav class="menu" aria-label="Menú principal">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="#servicios">Servicios</a></li>
      <li><a href="#acerca">Acerca del proyecto</a></li>
      <?php if (isset($_SESSION["usuario"])): ?>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="usuarios.php">Usuarios</a></li>
        <li><a href="logout.php">Cerrar sesión</a></li>
      <?php else: ?>
        <li><a href="login.php">Iniciar sesión</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <main class="contenedor">
    <section id="inicio" class="seccion">
      <h2>Inicio</h2>
      <p>
        Esta aplicación web integra estructura semántica HTML5, estilos externos CSS3,
        autenticación con sesiones PHP, conexión a MySQL y operaciones CRUD básicas.
      </p>

      <?php if (isset($_SESSION["usuario"])): ?>
        <p class="mensaje-exito">
          Sesión activa: <?php echo htmlspecialchars($_SESSION["usuario"]); ?>
        </p>
        <a class="boton" href="dashboard.php">Ir al dashboard</a>
      <?php else: ?>
        <a class="boton" href="login.php">Iniciar sesión</a>
      <?php endif; ?>
    </section>

    <section id="servicios" class="seccion tarjetas">
      <h2>Componentes desarrollados</h2>

      <article class="tarjeta">
        <h3>Frontend</h3>
        <p>HTML5 semántico, CSS externo y diseño responsivo con Flexbox.</p>
      </article>

      <article class="tarjeta">
        <h3>Backend</h3>
        <p>PHP para procesar autenticación, sesiones y lógica del sistema.</p>
      </article>

      <article class="tarjeta">
        <h3>Base de datos</h3>
        <p>MySQL para persistir usuarios y ejecutar operaciones CRUD.</p>
      </article>
    </section>

    <section id="acerca" class="seccion">
      <h2>Acerca del proyecto</h2>
      <p>
        El proyecto permite demostrar la integración entre la interfaz, la lógica del servidor
        y la capa de datos mediante una aplicación web funcional.
      </p>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
