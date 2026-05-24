<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->query("SELECT id, nombre, email, fecha_creacion FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios - Ingeniería Web II</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="encabezado">
    <div class="contenedor">
      <h1>Gestión de usuarios</h1>
      <p>CRUD básico con PHP y MySQL</p>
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
      <h2>Listado de usuarios</h2>

      <a class="boton" href="crear_usuario.php">Crear usuario</a>

      <div class="tabla-contenedor">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Fecha de creación</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $usuario): ?>
              <tr>
                <td><?php echo htmlspecialchars($usuario["id"]); ?></td>
                <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($usuario["email"]); ?></td>
                <td><?php echo htmlspecialchars($usuario["fecha_creacion"]); ?></td>
                <td>
                  <a class="enlace-accion" href="editar_usuario.php?id=<?php echo $usuario["id"]; ?>">Editar</a>
                  <a class="enlace-accion peligro" href="eliminar_usuario.php?id=<?php echo $usuario["id"]; ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <footer class="pie">
    <p>&copy; 2026 - Proyecto de Ingeniería Web II</p>
  </footer>
</body>
</html>
