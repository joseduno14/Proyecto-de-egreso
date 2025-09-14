function mostrarVentana(id) {
  const ventanas = document.querySelectorAll('.ventana, #inicio');
  
    ventanas.forEach(v => {
      v.classList.remove('ventana-activa');
    });
  
    const ventanaSeleccionada = document.getElementById(id);
    if (ventanaSeleccionada) {
      ventanaSeleccionada.classList.add('ventana-activa');
  }
}

window.addEventListener("load", function() {
  var buscador = document.getElementById("buscadorUsuarios");
  
    buscador.addEventListener("keyup", function() {
    mostrarVentana('usuarios');
  
      var texto = buscador.value.toLowerCase();
      var filas = document.querySelectorAll("#usuarios .tabla-usuarios tbody tr");
  
    filas.forEach(function(fila) {
      var nombre = fila.cells[1].textContent.toLowerCase();
      var rol = fila.cells[3].textContent.toLowerCase();
  
    fila.style.display = (nombre.includes(texto) || rol.includes(texto)) ? "" : "none";
    });
  });
});
  