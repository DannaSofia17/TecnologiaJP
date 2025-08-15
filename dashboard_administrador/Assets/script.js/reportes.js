// Funcion para listar los productos y caracteristicas de la tabla
let reportes;
document.addEventListener("DOMContentLoaded", function(){
    reportes = $('#tablax').DataTable({
        ajax: {
            url: base_url + 'reportes/listarreportes',
            dataSrc: ''
        },
        columns: [
            { data : "id_venta" },
            { data : "fecha" },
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
