//  Funcion para que el boton salir cierre el modal igual que la x
$(document).ready(function() {
    $('#btnSalir').on('click', function() {
    $('#nuevo_producto').modal('hide');
    });
});

// Funcion para poner puntos en el campo precio
document.addEventListener("DOMContentLoaded", function() {
    const precioInput = document.getElementById("precio");

    precioInput.addEventListener("input", function(event) {
        let value = event.target.value;
      // Eliminar todos los caracteres que no sean números
        value = value.replace(/\D/g, '');
      // Formatear el valor con puntos cada tres dígitos
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        event.target.value = value;
    });
});
document.addEventListener("DOMContentLoaded", function() {
    const precioInput = document.getElementById("precio_compra");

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
let Productos;
document.addEventListener("DOMContentLoaded", function(){
    Productos = $('#tablax').DataTable({
        ajax: {
            url: base_url + 'Productos/listar',
            dataSrc: ''
        },
        columns: [
            { data : "id_prod" },
            { data : "nom_prod" },
            { data : "marca_prod" },
            { data : "estado" },
            { data : "cantidad" },
            { data : "precio_prod" },
            { data : "id_prov" },
            { data : "id_categoria"},
            { data : "imagen"},
            { data : "acciones" }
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
function frmProductos() {
    document.getElementById("title").innerHTML = "Nuevo producto";
    document.getElementById("btnregistrar").innerHTML = "Registrar";
    document.getElementById("modalestado").style.display = "block";
    document.getElementById("modalcantidad").style.display = "block";
    document.getElementById("modalpreciocompra").style.display = "block";
    document.getElementById("frmProducto").reset();
    $('#nuevo_producto').modal("show");
    document.getElementById("id_prod").value = "";
    deleteImg();
}

// Funcion para validar que todos los campos del modal esten completos
function registrarproductos(e) {
    e.preventDefault();
    const nom_prod = document.getElementById("nombre");
    const marca_prod = document.getElementById("marca");
    const estado = document.getElementById("estado");
    const cantidad = document.getElementById("cantidad");
    const precio_prod = document.getElementById("precio");
    const precio_compra = document.getElementById("precio_compra"); // Nuevo campo para precio de compra
    const color = document.getElementById("color");
    const descripcion = document.getElementById("descripcion");
    const id_prov = document.getElementById("id_prov");
    const id_categoria = document.getElementById("id_categoria");
    
    if (nom_prod.value == "" || marca_prod.value == "" || estado.value == "" || cantidad.value == "" || 
    precio_prod.value == "" || precio_compra.value == "" || color.value == "" || descripcion.value == "" || id_prov.value == "" || 
    id_categoria.value == "") {
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Todos los campos deben estar completos',
            showConfirmButton: false,
            timer: 1500,
        });
    } else {
        const url = base_url + "Productos/registrar";
        const frm = document.getElementById("frmProducto");
        const formData = new FormData(frm);
        
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(formData);
        http.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                const res = JSON.parse(this.responseText);
                if (res === "si" || res === "modificado") {
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: res === "si" ? "El producto se registró con éxito." : "El producto se modificó con éxito.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    frm.reset();
                    $("#nuevo_producto").modal("hide");
                    Productos.ajax.reload();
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

function btnEditarproducto(id_prod) {
    const url = base_url + "Productos/editar/"+id_prod;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            const res = JSON.parse(this.responseText);
            if (res.estado === 'No disponible') {
                Swal.fire({
                    icon: 'error',
                    title: 'Producto no disponible',
                    text: 'El producto está desactivado y no puede ser modificado.',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                document.getElementById("title").innerHTML = "Editar producto";
                document.getElementById("btnregistrar").innerHTML = "Modificar";
                document.getElementById("modalestado").style.display = "none";
                document.getElementById("modalcantidad").style.display = "none";
                document.getElementById("modalpreciocompra").style.display = "none";
                document.getElementById("id_prod").value = res.id_prod;
                document.getElementById("nombre").value = res.nom_prod;
                document.getElementById("marca").value = res.marca_prod;
                document.getElementById("estado").value = res.estado;
                document.getElementById("cantidad").value = res.cantidad;
                document.getElementById("precio").value = res.precio_prod;
                document.getElementById("precio_compra").value = res.precio_compra; // Asegúrate de que este campo esté en el HTML
                document.getElementById("color").value = res.color;
                document.getElementById("descripcion").value = res.descripcion;
                document.getElementById("id_prov").value = res.id_prov;
                document.getElementById("id_categoria").value = res.id_categoria;
                document.getElementById("img-preview").src = base_url + '../assets/images/img/' + res.foto;
                document.getElementById("icon-cerrar").innerHTML = `<button class="btn btn-danger" onclick="deleteImg()"><i class='bx bx-x'></i></button>`; 
                document.getElementById("icon-image").classList.add("d-none");
                document.getElementById("foto_actual").value = res.foto;

                $('#nuevo_producto').modal("show");
            }
        }
    }
}

function btndesactivarproducto(id_prod) {
    const url = base_url + "Productos/editar/" + id_prod;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.estado === 'No disponible') {
                Swal.fire({
                    title: "Producto desactivado",
                    text: "Este producto ya está en estado 'No disponible'.",
                    icon: "error",
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                Swal.fire({
                    title: "¿Está seguro de desactivar el producto?",
                    text: "El producto no se eliminará de forma permanente, simplemente cambiará su estado a 'No disponible'.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = base_url + "Productos/desactivar/" + id_prod;
                        const http = new XMLHttpRequest();
                        http.open("GET", url, true);
                        http.send();
                        http.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                const res = JSON.parse(this.responseText);
                                if (res == "ok") {
                                    Swal.fire({
                                        title: "Éxito!",
                                        text: "Producto desactivado con éxito.",
                                        icon: "success"
                                    });
                                    Productos.ajax.reload();
                                } else {
                                    Swal.fire({
                                        title: "Error!",
                                        text: res,
                                        icon: "error"
                                    });
                                }
                            }
                        }
                    }
                });
            }
        }
    }
}

function btnReingresarproducto(id_prod) {
    const url = base_url + "Productos/editar/" + id_prod;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.estado === 'disponible') {
                Swal.fire({
                    title: "Producto activado",
                    text: "Este producto ya está en estado 'disponible'.",
                    icon: "error",
                    showConfirmButton: false,
                    timer: 2100
                });
            } else {
                Swal.fire({
                    title: "¿Está seguro de activar el producto?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = base_url + "Productos/reingresar/" + id_prod;
                        const http = new XMLHttpRequest();
                        http.open("GET", url, true);
                        http.send();
                        http.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                const res = JSON.parse(this.responseText);
                                if (res == "ok") {
                                    Swal.fire({
                                        title: "Éxito!",
                                        text: "Producto activado con éxito.",
                                        icon: "success"
                                    });
                                    Productos.ajax.reload();
                                } else {
                                    Swal.fire({
                                        title: "Error!",
                                        text: res,
                                        icon: "error"
                                    });
                                }
                            }
                        }
                    }
                });
            }
        }
    }
}

function btnEliminarProducto(id_prod) {
    Swal.fire({
        title: "¿Está seguro de eliminar el producto?",
        text: "Esta acción no se puede deshacer.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Productos/eliminar/" + id_prod;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    try {
                        const res = JSON.parse(this.responseText);
                        if (res == "ok") {
                            Swal.fire({
                                title: "¡Éxito!",
                                text: "El producto ha sido eliminado.",
                                icon: "success"
                            });
                            Productos.ajax.reload();
                        } else {
                            Swal.fire({
                                title: "¡Error!",
                                text: res,
                                icon: "error"
                            });
                        }
                    } catch (e) {
                        console.error("Error parsing JSON:", e);
                        console.error("Server response:", this.responseText);
                        Swal.fire({
                            title: "¡Error!",
                            text: "Hubo un problema al procesar la respuesta del servidor.",
                            icon: "error"
                        });
                    }
                }
            }
        }
    });
}