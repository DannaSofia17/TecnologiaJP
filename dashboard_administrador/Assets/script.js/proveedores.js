// Funcion para listar los productos y caracteristicas de la tabla
let Proveedores;
document.addEventListener("DOMContentLoaded", function(){
    Proveedores = $('#tablaproveedor').DataTable({
        ajax: {
            url: base_url + 'Proveedores/listarProveedores',
            dataSrc: ''
        },
        columns: [
            { data : "nom_prov" },
            { data : "telefono_prov" },
            { data : "correo_prov" },
            { data : "direccion_prov" },
            { data : "estado" },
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

        lengthMenu: [ [5,10,15], [5,10,15] ],
    });
});

// Funcion para llamar el modal, para mostrarlo en pantalla.
function frmProveedores() {
    document.getElementById("title").innerHTML = "Nuevo proveedor";
    document.getElementById("btnregistrar").innerHTML = "Registrar";
    document.getElementById("modalestado").style.display = "block";
    document.getElementById("frmProveedor").reset();
    $('#nuevo_proveedor').modal("show");
    document.getElementById("id_prov").value = "";
}

//  Funcion para que el boton salir cierre el modal
$(document).ready(function() {
    $('#btnSalirproveedor').on('click', function() {
    $('#nuevo_proveedor').modal('hide');
    });
});

function registrarproveedores(e) {
    e.preventDefault();
    const nom_prov = document.getElementById("nombre_prov").value;
    const telefono_prov = document.getElementById("telefono_prov").value;
    const correo_prov = document.getElementById("correo_prov").value;
    const direccion_prov = document.getElementById("direccion_prov").value;
    const estado = document.getElementById("estado").value;

    // Expresión regular para validar el correo electrónico
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

    if (nom_prov === "" || telefono_prov === "" || correo_prov === "" || direccion_prov === "" || estado === "") {
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'Todos los campos deben estar completos',
            showConfirmButton: false,
            timer: 1500,
        });
    } else if (!emailPattern.test(correo_prov)) {
        Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'El correo electrónico no es válido',
            showConfirmButton: false,
            timer: 1500,
        });
    } else {
        const url = base_url + "Proveedores/registrar";
        const frm = document.getElementById("frmProveedor");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                try {
                    const res = JSON.parse(this.responseText);
                    if (res == "si" || res == "modificado") {
                        Swal.fire({
                            position: "center",
                            icon: "success",
                            title: res == "si" ? "El proveedor se registró con éxito." : "El proveedor se modificó con éxito.",
                            showConfirmButton: false,
                            timer: 1500
                        });
                        frm.reset();
                        $("#nuevo_proveedor").modal("hide");
                        Proveedores.ajax.reload();
                    } else {
                        Swal.fire({
                            position: "center",
                            icon: "error",
                            title: res,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                } catch (error) {
                    console.error("Error parsing JSON:", error);
                    console.error("Response text:", this.responseText);
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: 'Ocurrió un error inesperado.',
                        showConfirmButton: false,
                        timer: 1500,
                    });
                }
            }
        }
    }
}

function btnEditarproveedor(id_prov) {
    const url = base_url + "Proveedores/editar/" + id_prov;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            const res = JSON.parse(this.responseText);
            if (res.estado === 'Inactivo') {
                Swal.fire({
                    icon: 'error',
                    title: 'Proveedor inactivo',
                    text: 'El proveedor está desactivado y no puede ser modificado.',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                document.getElementById("title").innerHTML = "Editar proveedor";
                document.getElementById("btnregistrar").innerHTML = "Modificar";
                document.getElementById("modalestado").style.display = "none";
                document.getElementById("id_prov").value = res.id_prov;
                document.getElementById("nombre_prov").value = res.nom_prov;
                document.getElementById("telefono_prov").value = res.telefono_prov;
                document.getElementById("correo_prov").value = res.correo_prov;
                document.getElementById("direccion_prov").value = res.direccion_prov;
                document.getElementById("estado").value = res.estado;
                $('#nuevo_proveedor').modal("show");
            }
        }
    }
}

function btndesactivarproveedor(id_prov) {
    const url = base_url + "Proveedores/editar/" + id_prov;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.estado === 'Inactivo') {
                Swal.fire({
                    title: "Proveedor desactivado",
                    text: "El proveedor ya está en estado 'Inactivo'.",
                    icon: "error",
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                Swal.fire({
                    title: "¿Está seguro de desactivar el proveedor?",
                    text: "El proveedor no se eliminará de forma permanente, simplemente cambiará su estado a 'Inactivo'.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = base_url + "Proveedores/desactivar/" + id_prov;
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
                                    Proveedores.ajax.reload();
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

function btnReingresarproveedor(id_prov) {
    const url = base_url + "Proveedores/editar/" + id_prov;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            if (res.estado === 'Activo') {
                Swal.fire({
                    title: "Proveedor activo",
                    text: "El proveedor ya está en estado 'Activo'.",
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
                        const url = base_url + "Proveedores/reingresar/" + id_prov;
                        const http = new XMLHttpRequest();
                        http.open("GET", url, true);
                        http.send();
                        http.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                const res = JSON.parse(this.responseText);
                                if (res == "ok") {
                                    Swal.fire({
                                        title: "Éxito!",
                                        text: "Proveedor activado con éxito.",
                                        icon: "success"
                                    });                          
                                    Proveedores.ajax.reload();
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

function btnEliminarproveedor(id_prov) {
    Swal.fire({
        title: "¿Está seguro de eliminar el proveedor?",
        text: "Esta acción no se puede deshacer.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Proveedores/eliminar/" + id_prov;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "El proveedor ha sido eliminado.",
                            icon: "success"
                        });
                        Proveedores.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "¡Error!",
                            text: res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });
}