
<?php require_once "dependencias.php" ?>

<!DOCTYPE html>
<html>
<head>
  <title></title>
</head>
<body>
  <!-- Begin Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/venta.jpg" alt="Logo" class="sidebar-logo">
      <h3>Sistema de Ventas</h3>
    </div>
    <ul class="sidebar-menu">
      <li><a href="inicio.php"><span class="glyphicon glyphicon-home"></span> Inicio</a></li>
      <li><a href="#" class="submenu-toggle"><span class="glyphicon glyphicon-list-alt"></span> Artículos</a>
        <ul class="submenu">
          <li><a href="categorias.php">Categorías</a></li>
          <li><a href="articulos.php">Artículos</a></li>
        </ul>
      </li>
      <?php if($_SESSION['usuario']=="admin"): ?>
      <li><a href="usuarios.php"><span class="glyphicon glyphicon-user"></span> Usuarios</a></li>
      <?php endif; ?>
      <li><a href="clientes.php"><span class="glyphicon glyphicon-user"></span> Clientes</a></li>
      <li><a href="ventas.php"><span class="glyphicon glyphicon-usd"></span> Ventas</a></li>
      <li><a href="../procesos/salir.php" style="color: #fff; background: #d9534f; border-radius: 4px; margin-top: 20px; text-align: center;"><span class="glyphicon glyphicon-log-out"></span> Cerrar sesión</a></li>
    </ul>
  </div>

</body>
</html>

<script type="text/javascript">
  $(document).ready(function() {
    // Manejo del submenú
    $('.submenu-toggle').click(function(e) {
      e.preventDefault();
      $(this).parent().find('.submenu').slideToggle();
    });

    // Ajuste del logo al hacer scroll
    $(window).scroll(function() {
      if ($(document).scrollTop() > 150) {
        $('.logo').height(200);
      } else {
        $('.logo').height(100);
      }
    });
  });
</script>