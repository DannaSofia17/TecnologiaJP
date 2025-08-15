// Funcion para listar los productos y caracteristicas de la tabla
let usuarios;
document.addEventListener("DOMContentLoaded", function(){
    usuarios = $('#tablax').DataTable({
        ajax: {
            url: base_url + 'usuarios/listarusuarios',
            dataSrc: ''
        },

        columns: [
            { data : "id_rol" },
            { data : "nombre_u" },
            { data : "correo_u" },
            { data : "num_contacto_u" },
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

    $('#filterRol').on('change', function() {
        let selectedRol = $(this).val();
        usuarios.ajax.url(base_url + 'usuarios/listarusuarios?id_rol=' + selectedRol).load();
    });

});

function btnEditarRol(id_u, id_rol_actual) {
    Swal.fire({
        title: 'Cambiar Rol del Usuario',
        input: 'select',
        inputOptions: {
            1: '1- Administrador',
            2: '2- Trabajador',
            3: '3- Cliente'
        },
        inputValue: id_rol_actual,
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        cancelButtonText: 'Cancelar',
        inputValidator: (value) => {
            return new Promise((resolve) => {
                if (value) {
                    resolve()
                } else {
                    resolve('Debe seleccionar un rol')
                }
            })
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const id_rol = result.value;
            const url = base_url + "usuarios/actualizarRol/" + id_u;
            const http = new XMLHttpRequest();
            http.open("POST", url, true);
            http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            http.send("id_rol=" + id_rol);
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Rol del usuario actualizado.",
                            icon: "success"
                        });
                        usuarios.ajax.reload();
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

function btndesactivarusuario(id_u){
    // Obtener el estado actual del usuario antes de desactivarlo
    const urlEstado = base_url + "usuarios/obtenerEstado/" + id_u;
    const httpEstado = new XMLHttpRequest();
    httpEstado.open("GET", urlEstado, true);
    httpEstado.send();
    httpEstado.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            const res = JSON.parse(this.responseText);
            if(res.estado === "Inactivo"){
                Swal.fire({
                    title: "Usuario desactivado",
                    text: "El usuario ya está inactivo.",
                    icon: "error"
                });
            } else {
                // Proceder con la desactivación si el usuario no está inactivo
                Swal.fire({
                    title: "¿Está seguro de desactivar el usuario?",
                    text: "El usuario no será eliminado de forma permanente; simplemente, su estado cambiará a 'Inactivo' y no podrá utilizar su cuenta.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = base_url + "usuarios/desactivar/"+id_u;
                        const http = new XMLHttpRequest();
                        http.open("GET", url, true);
                        http.send();
                        http.onreadystatechange = function(){
                            if(this.readyState == 4 && this.status == 200){
                                const res = JSON.parse(this.responseText);
                                if (res == "ok") {
                                    Swal.fire({
                                        title: "Éxito!",
                                        text: "Usuario desactivado con éxito.",
                                        icon: "success"
                                    });
                                    usuarios.ajax.reload();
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

function btnReingresarusuario(id_u){
    const urlEstado = base_url + "usuarios/obtenerEstado/" + id_u;
    const httpEstado = new XMLHttpRequest();
    httpEstado.open("GET", urlEstado, true);
    httpEstado.send();
    httpEstado.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200){
            const res = JSON.parse(this.responseText);
            if(res.estado === "Activo"){
                Swal.fire({
                    title: "Usuario activado",
                    text: "El usuario ya está activo.",
                    icon: "error"
                });
            } else {
                // Proceder con la activación si el usuario no está activo
                Swal.fire({
                    title: "¿Está seguro de activar el usuario?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = base_url + "usuarios/reingresar/"+id_u;
                        const http = new XMLHttpRequest();
                        http.open("GET", url, true);
                        http.send();
                        http.onreadystatechange = function(){
                            if(this.readyState == 4 && this.status == 200){
                                const res = JSON.parse(this.responseText);
                                if (res == "ok") {
                                    Swal.fire({
                                        title: "Éxito!",
                                        text: "Usuario activado con éxito.",
                                        icon: "success"
                                    });
                                    usuarios.ajax.reload();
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

function btnEliminarusuario(id_u) {
    Swal.fire({
        title: "¿Está seguro de eliminar el usuario?",
        text: "Esta acción no se puede deshacer.",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "usuarios/eliminar/" + id_u;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "El usuario ha sido eliminado.",
                            icon: "success"
                        });
                        usuarios.ajax.reload();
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