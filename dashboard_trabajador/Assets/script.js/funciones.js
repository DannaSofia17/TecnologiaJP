// Funcionalidad y contenido de la barra del dashboard
window.onload = function() {
    const sidebar = document.querySelector(".sidebar");
    const closeBtn = document.querySelector("#btn");
    const searchBtn = document.querySelector(".bx-search");
  
    closeBtn.addEventListener("click", function() {
      sidebar.classList.toggle("open");
      menuBtnChange();
    });
  
    searchBtn.addEventListener("click", function() {
      sidebar.classList.toggle("open");
      menuBtnChange();
    });
  
    function menuBtnChange() {
      if (sidebar.classList.contains("open")) {
        closeBtn.classList.replace("bx-menu", "bx-menu-alt-right");
      } else {
        closeBtn.classList.replace("bx-menu-alt-right", "bx-menu");
      }
    }
  };

// Funcion para la funcionalidad de la x en el modal.
const cerrarBoton = document.querySelector('#nuevo_producto .close');
  if (cerrarBoton) {
    cerrarBoton.addEventListener('click', function() {
    $('#nuevo_producto').modal('hide'); 
    });
}

const cerrarmodal = document.querySelector('#nuevo_proveedor .close');
  if (cerrarmodal) {
    cerrarmodal.addEventListener('click', function() {
    $('#nuevo_proveedor').modal('hide'); 
    });
}

const cerrarmodalentradas = document.querySelector('#nueva_entrada .close');
  if (cerrarmodalentradas) {
    cerrarmodalentradas.addEventListener('click', function() {
    $('#nueva_entrada').modal('hide'); 
    });
}

const cerrarmodalenvios = document.querySelector('#nuevo_envio .close');
  if (cerrarmodalenvios) {
    cerrarmodalenvios.addEventListener('click', function() {
    $('#nuevo_envio').modal('hide'); 
    });
}