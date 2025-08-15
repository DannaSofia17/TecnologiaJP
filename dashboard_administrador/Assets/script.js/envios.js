//  Funcion para que el boton salir cierre el modal
$(document).ready(function() {
    $('#btnSalir').on('click', function() {
    $('#nuevo_envio').modal('hide');
    });
});

// Funcion para listar los productos y caracteristicas de la tabla
let envios;
document.addEventListener("DOMContentLoaded", function() {
    $('#tablax').DataTable({
        ajax: {
            url: base_url + 'envios/listar',
            type: "GET",
            dataSrc: function(json) {
                // Asignar la respuesta del servidor a la variable global envios
                envios = json.data;
                return json.data;
            }
        },
        columns: [
            { data: "nombre_u" },
            { data: "tipo_entrega" },
            { data: "id_metodo_pago" },
            { data: "total" },
            { data: "fecha_compra" },
            {
                data: "estado_envio",
                render: function(data) {
                    return data === 'Aprobado' ? 
                        '<span class="badge badge-success">Aprobado</span>' : 
                        '<span class="badge badge-danger">No aprobado</span>';
                }
            },
            { data: "acciones" }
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
            zeroRecords: "No se encontraron datos con tu búsqueda",
            emptyTable: "No hay datos disponibles en la tabla.",
            paginate: {
                first: "Primero",
                previous: "Anterior",
                next: "Siguiente",
                last: "Último"
            },
            aria: {
                sortAscending: ": activar para ordenar la columna en orden ascendente",
                sortDescending: ": activar para ordenar la columna en orden descendente"
            }
        },
        lengthMenu: [ [10, 15, 20], [10, 15, 20] ],
    });
});

// Funcion para llamar el modal, para mostrarlo en pantalla.
function frmEnvios(id_envio) {
    if (!envios) {
        alert("Los datos de envíos no están disponibles.");
        return;
    }

    const envio = envios.find(e => e.id_envio === id_envio); // Usar id_envio en lugar de id_u

    if (envio) {
        /* Información del Usuario */
        document.getElementById('nombre_u').value = envio.nombre_u;
        document.getElementById('correo_u').value = envio.correo_u;
        document.getElementById('num_contacto_u').value = envio.num_contacto_u;
        document.getElementById('tipo_documento').value = envio.tipo_documento;
        document.getElementById('num_doc').value = envio.num_doc;

        /* Información del Envío */
        document.getElementById('id_envio').value = envio.id_envio;
        document.getElementById('tipo_entrega').value = envio.tipo_entrega;
        document.getElementById('municipio').value = envio.municipio;
        document.getElementById('departamento').value = envio.departamento;
        document.getElementById('tipo_via').value = envio.tipo_via;
        document.getElementById('numero_via_prefijo').value = envio.numero_via_prefijo;
        document.getElementById('numero_via_generadora_prefijo').value = envio.numero_via_generadora_prefijo;
        document.getElementById('numero_placa').value = envio.numero_placa;
        document.getElementById('complemento_direccion').value = envio.complemento_direccion;
        document.getElementById('notas_envio').value = envio.notas_envio;

        /* Información de los Productos */
        let productosHtml = '';
        envio.productos.forEach(prod => {
            productosHtml += `
                <div class="form-group">
                    <label>Producto: ${prod.nom_prod}</label>
                    <input class="form-control" value="Precio: ${prod.precio_prod}" readonly>
                    <input class="form-control" value="Cantidad: ${prod.cantidad}" readonly>
                    <input class="form-control" value="Subtotal: ${prod.sub_total}" readonly>
                </div>`;
        });
        document.getElementById('productos-container').innerHTML = productosHtml;

        /* Información de la Compra */
        document.getElementById('fecha_compra').value = envio.fecha_compra;
        document.getElementById('total').value = envio.total;
        document.getElementById('id_metodo_pago').value = envio.id_metodo_pago;

        $('#nuevo_envio').modal("show");
    } else {
        alert("No se encontró la información del envío.");
    }
}

// Función para editar el estado del envío
function btnEditarestado(id_envio) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "El estado del envío cambiará a 'Aprobado'.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cambiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Hacer la petición AJAX para actualizar el estado
            $.ajax({
                url: base_url + 'envios/actualizarEstado',
                type: 'POST',
                data: {
                    id_envio: id_envio,
                    estado_envio: 'Aprobado'
                },
                success: function(response) {
                    if (typeof response === 'string') {
                        response = JSON.parse(response);
                    }

                    console.log(response);  // Depuración: Mostrar la respuesta en la consola

                    if (response.success === true) {
                        Swal.fire(
                            'Estado actualizado',
                            response.message || 'El estado del envío ha sido actualizado con éxito.',
                            'success'
                        ).then(() => {
                            // Recargar la tabla después de la confirmación de éxito
                            $('#tablax').DataTable().ajax.reload(null, false); // Recargar manteniendo la página actual
                        });
                    } else {
                        Swal.fire(
                            'Error',
                            response.message || 'No se pudo actualizar el estado.',
                            'error'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);  // Depuración: Ver el error detallado
                    Swal.fire(
                        'Error',
                        'Ocurrió un error en el servidor.',
                        'error'
                    );
                }
            });
        }
    });
}

// Función para eliminar una compra por su id_envio
function btnEliminarProducto(id_envio) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se eliminará la compra seleccionada.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Hacer la petición AJAX para eliminar la compra
            $.ajax({
                url: base_url + 'envios/eliminarCompra',
                type: 'POST',
                data: {
                    id_envio: id_envio
                },
                success: function(response) {
                    if (typeof response === 'string') {
                        response = JSON.parse(response);
                    }

                    if (response.success === true) {
                        Swal.fire(
                            'Eliminado',
                            response.message || 'La compra ha sido eliminada con éxito.',
                            'success'
                        ).then(() => {
                            // Recargar la tabla después de eliminar
                            $('#tablax').DataTable().ajax.reload(null, false); // Recargar manteniendo la página actual
                        });
                    } else {
                        Swal.fire(
                            'Error',
                            response.message || 'No se pudo eliminar la compra.',
                            'error'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);  // Para depuración
                    Swal.fire(
                        'Error',
                        'Ocurrió un error en el servidor.',
                        'error'
                    );
                }
            });
        }
    });
}





