//  Funcion para que el boton salir cierre el modal
$(document).ready(function() {
    $('#btnSalir').on('click', function() {
    $('#nueva_entrada').modal('hide');
    });
});

// Función para colocar puntos en el campo precio 
document.addEventListener("DOMContentLoaded", function() {
    const precioInput = document.getElementById("precio_entrada");

    precioInput.addEventListener("input", function(event) {
        let value = event.target.value;
      // Eliminar todos los caracteres que no sean números
        value = value.replace(/\D/g, '');
      // Formatear el valor con puntos cada tres dígitos
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        event.target.value = value;
    });
});

// Funcion para listar los productos y caracteristicas de la tabla
let entradas;
document.addEventListener("DOMContentLoaded", function(){
    entradas = $('#tablax').DataTable({
        ajax: {
            url: base_url + 'Entradas/listarentradas',
            dataSrc: ''
        },
        columns: [
            { data : "nom_prov" },
            { data : "nom_prod" },
            { data : "precio_compra" },
            { data : "cantidad" },
            { data : "Fecha" }
        ],

        language: {
            processing: "Tratamiento en curso...",
            search: "Buscar&nbsp;:",
            lengthMenu: "Agrupar de _MENU_ items",
            info: "Mostrando del item _START_ al _END_ de un total de _TOTAL_ items",
            infoEmpty: "No existen datos.",
            infoFiltered: "(filtrado de _MAX_ elementos en total)",
            infoPostFix: "",
            loadingRecords: "Cargando...",
            zeroRecords: "No se encontraron datos con tu busqueda",
            emptyTable: "No hay datos disponibles en la tabla.",
            paginate: {
                first: "Primero",
                previous: "Anterior",
                next: "Siguiente",
                last: "Ultimo"
        },
        aria: {
            sortAscending: ": active para ordenar la columna en orden ascendente",
            sortDescending: ": active para ordenar la columna en orden descendente"
        }
        },

        scrollY: {
            type: "auto",
            style: {
                margin: "10px 0",
                whitespace: "nowrap",
                justifycontent: "flex-end",
            },
        },

        lengthMenu: [ [10,15,20], [10,15,20] ],
    });
});

// Funcion para llamar el modal, para mostrarlo en pantalla.
function frmEntradas() {
    document.getElementById("frmentrada").reset();
    $('#nueva_entrada').modal("show");
    cargarProveedores();
}

// Funcion para traer los productos existentes y mostrarlos como opcion en el campo producto
$(document).ready(function() {
    $('#producto').on('input', function() {
      var query = $(this).val();
      if(query != '') {
        $.ajax({
          url: base_url + "Entradas/buscarProductos",
          method: "POST",
          data: {query:query},
          success: function(data) {
            $('#sugerencias-productos').fadeIn();
            $('#sugerencias-productos').html(data);
          }
        });
      } else {
        $('#sugerencias-productos').fadeOut();
      }
    });
  
    $(document).on('click', '.sugerencia', function() {
      $('#producto').val($(this).text());
      $('#sugerencias-productos').fadeOut();
    });
});

// Funcion para traer los proveedores existentes y mostrarlos como opcion en el campo proveedores
function cargarProveedores() {
    $.ajax({
        url: base_url + 'Entradas/getProveedores',
        type: 'GET',
        success: function(response) {
            const proveedores = JSON.parse(response);
            let opciones = '<option value="">Seleccione un proveedor</option>';
            proveedores.forEach(function(proveedor) {
                opciones += `<option value="${proveedor.nom_prov}">${proveedor.nom_prov}</option>`;
            });
            $('#proveedor').html(opciones);
        }
    });
}

// Funcion para agregar una nueva entrada 
function registrarentradas(e) {
    e.preventDefault();

    const nom_prov = document.getElementById("proveedor").value;
    const nom_prod = document.getElementById("producto").value;
    const cantidad = document.getElementById("cantidad").value;
    const precio_compra = document.getElementById("precio_entrada").value;

    if (nom_prov === "" || nom_prod === "" || cantidad === "" || precio_compra === "") {
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Todos los campos deben estar completos',
            showConfirmButton: false,
            timer: 1500,
        });
    } else {
        const url = base_url + "Entradas/registrar";
        const frm = document.getElementById("frmentrada");
        const formData = new FormData(frm);
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(formData);
        http.onreadystatechange = function(){
            if(this.readyState === 4 && this.status === 200){
                const res = JSON.parse(this.responseText);
                if (res === "si") {
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: "Entrada registrada con éxito.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    frm.reset();
                    $('#nueva_entrada').modal("hide");
                    entradas.ajax.reload();
                } else {
                    Swal.fire({
                        position: "center",
                        icon: "error",
                        title: res,
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }
        }
    }
}