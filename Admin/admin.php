<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Panel de Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <div class="sidebar">
    <h2>Panel Admin</h2>
    <a href="#" onclick="mostrarVentana('agregar')">Agregar</a>
    <a href="#" onclick="mostrarVentana('quitar')">Quitar</a>
    <a href="#" onclick="mostrarVentana('editar')">Editar</a>
    <a href="#" onclick="mostrarVentana('servicios')">Servicios</a>
    <a href="#" onclick="mostrarVentana('usuarios')">Usuarios</a>
  </div>

  <div class="content">
    <div id="inicio" class="ventana-activa">
      <h1>Bienvenido administrador de M&L</h1>
      <p>Seleccione en la barre lateral en lo que quiere trabajar..</p>
    </div>

    <div id="agregar" class="ventana">
        <h1>Agregar</h1>
        <p>Aquí puedes agregar nuevos barberos</p>
      
        <form class="agregar" action="agregar.php" method="POST">
          <label for="ci_usuario">Cédula:</label>
          <input type="text" name="ci_usuario" id="ci_usuario" required>
      
          <label for="nombre">Nombre:</label>
          <input type="text" name="nombre" id="nombre" required>
      
          <label for="apellido">Apellido:</label>
          <input type="text" name="apellido" id="apellido" required>
      
          <label for="correo">Correo:</label>
          <input type="email" name="correo" id="correo" required>
      
          <label for="contraseña">Contraseña:</label>
          <input type="password" name="contraseña" id="contraseña" required>
      
          <label for="horario_inc">Horario de entrada:</label>
          <input type="time" name="horario_inc" id="horario_inc" required>
      
          <label for="horario_fin">Horario de salida:</label>
          <input type="time" name="horario_fin" id="horario_fin" required>
      
          <button type="submit">Agregar Barbero</button>
        </form>
      </div>

    <div id="quitar" class="ventana">
      <h1>Quitar</h1>
      <p>Acá podes borrar registros</p>
      <?php
    require_once "../db.php"; // la conexion a la bd

    $resultado = $db->query("SELECT ci_usuario, nombre, apellido, correo FROM empleado"); // consulta para los datos de los empleados

    if ($resultado->num_rows > 0) { // verifica si hay al menos 1 empleado, si es mayor a 1 se ejecuta lo de abajo
        echo "<table class='tabla-barberos'>";
        echo "<thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Acción</th>
                </tr>
              </thead>";
        echo "<tbody>";
        while ($barbero = $resultado->fetch_assoc()) { // agarra los datos de la bd y los organiza en la tabla como arreglo asociativo
            echo "<tr>"; //se muestran los datos en tabkas y se agrega la accion eliminar
            echo "<td>{$barbero['ci_usuario']}</td>";
            echo "<td>{$barbero['nombre']}</td>";
            echo "<td>{$barbero['apellido']}</td>";
            echo "<td>{$barbero['correo']}</td>";
            echo "<td> 
                    <form method='POST' action='quitar.php' style='display:inline;'>
                        <input type='hidden' name='ci_usuario' value='{$barbero['ci_usuario']}'>
                        <button type='submit'>Eliminar</button> 
                    </form>
                  </td>";
            echo "</tr>";
        } 
        echo "</tbody></table>";
    } else { //si no hay barberos registrados salta este error
        echo "<p>No hay barberos registrados </p>";
    }
    ?>
    </div>

    <div id="editar" class="ventana">
      <h1>Editar</h1>
      <p>Acá puedes editar registros existentes</p>
    </div>

    <div id="servicios" class="ventana">
      <h1>Servicios</h1>
      <p>Acá puedes administrar los servicios</p>
    </div>

    <div id="usuarios" class="ventana">
      <h1>Lista de Usuarios</h1>
        <p class="icon"><i class="fa-solid fa-magnifying-glass"></i><input class="filtro" type="text" id="buscadorUsuarios" placeholder="Buscar por rol o nombre"></p>
      <?php include("usuarios.php"); ?>
    </div>
  </div>

  <script src="admin.js"></script>
</body>
</html>