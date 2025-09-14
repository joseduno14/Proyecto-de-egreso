<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="styles.css">
    <title>Barbería</title>
</head>
<body>
    <nav class="nav">
        <div class="left">
            <div class="logo">
              <i class="fa-solid fa-scissors"></i>
              <h2>M&L Barbería</h2>
            </div>
        </div>

        <div class="right">
            <div class="menu"> 
            <ul>
    <li><a href="#inicio">Inicio</a></li>
    <li><a href="#servicios">Servicios</a></li>
    <li><a href="#contacto">Contacto</a></li>

    <?php
      if (isset($_SESSION['usuario'])) {
        echo "<li>" . $_SESSION['usuario'] . "</li>";

        // Si es admin se muestra el panel de admin
        if (isset($_SESSION['rol']) && $_SESSION['rol'] == "admin") {
            echo "<li><a class='admin' href='Admin/admin.php'>Panel Admin</a></li>";
        }

        // Si es barbero se muestra el botn de citas
        if (isset($_SESSION['rol']) && $_SESSION['rol'] == "empleado") {
            echo "<li><a class='barbero' href='citas.php'>Ver citas</a></li>";
        }

        echo "<li><a class='logout' href='Login/logout.php'>Cerrar sesión</a></li>";
      } 
      else {
        echo "<li><a class='register' href='Register/register.php'>Register</a></li>";
        echo "<li><a class='login' href='Login/login.php'>Iniciar sesión</a></li>";
      }
    ?>
</ul>
            </div>
        </div>
    </nav>

    <!--Inicio-->
    <div id="inicio" class="container-in">
        <div class="texts">
            <h1>Bienvenido a M&L Barbería y Peluquería</h1>
            <p>"Date un estilo nuevo, porque tu imagen se lo merece"</p>

        </div>
        <a href="#">Agendar una cita</a>
    </div>

    <!-- Servicios -->
<div class="container-serv">
    <h1 id="servicios">Servicios</h1>
    <h3>Para hombre y mujer</h3>
  
    <div class="servicios-grid">
      <div class="servicio">
        <h2>Servicio lavado de pelo</h2>
        <i data-lucide="droplet"></i>
        <p>Unisex</p>
      </div>
  
      <div class="servicio">
        <h2>Coloración</h2>
        <i data-lucide="palette"></i>
        <p>Unisex</p>
      </div>
  
      <div class="servicio">
        <h2>Servicio Maquilladora</h2>
        <i data-lucide="brush"></i>
        <p>Unisex</p>
      </div>
  
      <div class="servicio">
        <h2>Corte de cabello</h2>
        <i data-lucide="scissors"></i>
        <p>Femenino</p>
      </div>
  
      <div class="servicio">
        <h2>Servicio Brushing</h2>
        <i data-lucide="wind"></i>
        <p>Femenino</p>
      </div>
  
      <div class="servicio">
        <h2>Servicio Claritos</h2>
        <i data-lucide="sun"></i>
        <p>Femenino</p>
      </div>
  
      <div class="servicio">
        <h2>Arreglo de barba</h2>
        <i data-lucide="user"></i>
        <p>Masculino</p>
      </div>
  
      <div class="servicio">
        <h2>Arreglo de bigote</h2>
        <i data-lucide="user-round"></i>
        <p>Masculino</p>
      </div>
  
      <div class="servicio">
        <h2>Corte de cabello</h2>
        <i data-lucide="scissors"></i>
        <p>Masculino</p>
      </div>
    </div>
  </div>

  <div class="contenedor-cont">
    <h2>¡Gracias por visitarnos!</h2>
    <h4>Aquí tienes nuestro contacto</h4>
    <div class="contenedor-cont2">
      <div class="left-cont">
        <h3>Dirección del local</h3>
        <p>18 de Julio 992, 20000 Maldonado, Departamento de Maldonado</p>

        <h3 id="contacto">Formas de contacto</h3>
        <p><a href="https://instagram.com/marcelopereyrauruguay?igsh=MThycTIhcjR0ZmVhcQ=="><i class="fa-brands fa-instagram"></i>INSTAGRAM</a></p>
      </div>

      <div class="right-cont">
        <iframe class="mapa" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3272.0273967773637!2d-54.96130232488221!3d-34.905761973511474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95751a8255e3353f%3A0xbcc8c0e771609a8c!2s18%20de%20Julio%20992%2C%2020000%20Maldonado%2C%20Departamento%20de%20Maldonado!5e0!3m2!1ses!2suy!4v1756498523927!5m2!1ses!2suy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
  
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>
