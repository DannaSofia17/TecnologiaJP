//Funcion para llamar los datos que hay en la tabla metodo_pago y hacer que aparezcan en el option de ordenes.
$(document).ready(function() 
{
    $.ajax({
        url: 'http://localhost/TECNOLOGIAJP/dashboard_trabajador/Ventas/getmetodopago',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            var select = $('#metodo_pago');
            $.each(data, function(ordenes, value) {
                select.append('<option value="' + value.id_metodo_pago + '">' + value.metodo_pago + '</option>');
            });
        },
        error: function() {
            console.error('Error al cargar los metodos de pago.');
        }
    });
});

//Funcion para llamar productos existentes para generar una venta o compra
$(function() 
{
    $("#nombre").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: base_url + "ventas/buscarProductos",
                data: { term: request.term },
                dataType: "json",
                success: function(data) {
                    response($.map(data, function(item) {
                        return {
                            label: item.nom_prod,
                            value: item.nom_prod,
                            id: item.id_prod,
                            precio: item.precio_prod
                        };
                    }));
                }
            });
        },
        select: function(event, ui) {
            $("#id_prod").val(ui.item.id);
            $("#precio").val(ui.item.precio);
            $("#nombre").val(ui.item.value); // Establecer el nombre del producto seleccionado
        },
        minLength: 2
    });

    $("#nombre").on("keypress", function(e) {
        if (e.which == 13) {
            e.preventDefault(); // Evitar el comportamiento predeterminado del Enter (submit de formulario)
            buscarproducto();
        }
    });
});
function buscarproducto(e) 
{
    e.preventDefault();
    if (e.which == 13) { // Solo se ejecuta cuando se presiona "Enter"
        const nom_prod = document.getElementById("nombre").value;
        const nom_prod_encoded = encodeURIComponent(nom_prod);
        const url = base_url + "ventas/buscarproducto/" + nom_prod_encoded;
        const http = new XMLHttpRequest();
        http.open("GET", url, true);
        http.send();
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                if (res) {
                    document.getElementById("precio").value = res.precio_prod;
                    document.getElementById("id_prod").value = res.id_prod;
                } else {
                    // Solo muestra la alerta si el campo de búsqueda no está vacío
                    if (nom_prod.trim() !== '') {
                        Swal.fire({
                            position: "center",
                            icon: "error",
                            title: "El producto no existe",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                    document.getElementById("nombre").value = '';
                    document.getElementById("nombre").focus();
                }
            }
        }
    }
}

//Funcion para calcular el subtotal en el formulario
function calculardescuento(e) {
    const cant = parseFloat(document.getElementById("cantidad").value) || 0;
    const precio = parseFloat(document.getElementById("precio").value.replace(/\./g, '').replace(',', '.')) || 0;
    const descuento = parseFloat(document.getElementById("descuento").value) || 0;

    let total = 0;
    if (descuento === 0) {
        total = precio * cant;
    } else {
        const resultado = (precio * descuento) / 100;
        total = (precio - resultado) * cant;
    }
    document.getElementById("Sub_total").value = formatearNumero(total);
}
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("cantidad").addEventListener("input", recalcularSubtotal);
    document.getElementById("precio").addEventListener("input", recalcularSubtotal);
    document.getElementById("descuento").addEventListener("input", recalcularSubtotal);
});
function recalcularSubtotal() {
  const cantidadInput = document.getElementById("cantidad");
  const precioInput = document.getElementById("precio");
  const descuentoInput = document.getElementById("descuento");
  const subtotalInput = document.getElementById("Sub_total");

  if (cantidadInput && precioInput && descuentoInput && subtotalInput) {
      const cantidad = parseFloat(cantidadInput.value);
      const precio = parseFloat(precioInput.value.replace(/\./g, '').replace(',', '.'));
      const descuento = parseFloat(descuentoInput.value);  // Allow both integer and decimal

      let subtotal = precio * cantidad;
      if (descuento > 0) {
          subtotal -= (subtotal * descuento / 100);
      }

      subtotalInput.value = new Intl.NumberFormat('de-DE').format(subtotal);
  }
}
function formatearNumero(num) {
    if (num === '') {
        return '';
    }

    num = parseFloat(num).toFixed(2);
    num = num.replace(/\.00$/, '');

    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

//Funcion para calcular la devuelta en el div calculartotalypdf
function calculardevuelta(e) 
{
    const pagoInput = document.getElementById("Precio_pagado").value;
    const totalInput = document.getElementById("total").value.trim();

    const pago = parseFloat(pagoInput.replace(/\./g, ''));
    const total = parseFloat(totalInput.replace(/\./g, ''));

    console.log("Pago:", formatearNumero(pago), "Total:", formatearNumero(total));

    if (!isNaN(pago) && !isNaN(total)) {
        document.getElementById("valor_devuelto").value = formatearNumero(pago - total);
    } else {
        console.error("Los valores de pago y/o total no son números válidos.");
    }
}

//Funcion para permitir que se guarde y modifique un producto que se llamo en el formulario en la tabla y la base de datos
function registrarymodificarventa(e) {
    e.preventDefault();

    const frm = document.getElementById("frmventa");
    if (frm) {
        recalcularSubtotal();

        const cantidadInput = document.getElementById("cantidad");
        const precioInput = document.getElementById("precio");
        const descuentoInput = document.getElementById("descuento");
        const subtotalInput = document.getElementById("Sub_total");
        const idProdInput = document.getElementById("id_prod"); // El campo de ID del producto

        if (cantidadInput && precioInput && descuentoInput && subtotalInput && idProdInput) {
            const cantidad = parseFloat(cantidadInput.value);
            const precio_prod = parseFloat(precioInput.value.replace(/\./g, '').replace(',', '.'));
            const descuento = parseFloat(descuentoInput.value);
            const subtotal = parseFloat(subtotalInput.value.replace(/\./g, '').replace(',', '.'));
            const id_prod = parseInt(idProdInput.value);  // Asegúrate de que sea un número entero

            if (cantidad >= 0 && id_prod) {
                document.getElementById("precio_hidden").value = precio_prod;
                document.getElementById("Sub_total_hidden").value = subtotal;

                // Verificar la cantidad en el backend antes de registrar/modificar
                const verificarUrl = base_url + "ventas/verificarCantidad";
                const formData = new FormData();
                formData.append('id_prod', id_prod);

                const httpVerificar = new XMLHttpRequest();
                httpVerificar.open("POST", verificarUrl, true);
                httpVerificar.send(formData);

                httpVerificar.onreadystatechange = function() {
                    if (this.readyState === 4 && this.status === 200) {
                        try {
                            const resVerificar = JSON.parse(this.responseText);

                            if (resVerificar === 'ok') {
                                // El producto puede ser registrado o modificado
                                const url = base_url + "ventas/ingresar";
                                const http = new XMLHttpRequest();
                                http.open("POST", url, true);
                                http.send(new FormData(frm));
                                http.onreadystatechange = function() {
                                    if (this.readyState === 4 && this.status === 200) {
                                        try {
                                            const res = JSON.parse(this.responseText);
                                            if (res === 'ok') {
                                                Swal.fire({
                                                    position: "center",
                                                    icon: "success",
                                                    title: "Producto registrado con éxito",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                frm.reset();
                                                cargarventa();
                                            } else if (res === 'modificado') {
                                                Swal.fire({
                                                    position: "center",
                                                    icon: "success",
                                                    title: "Producto modificado con éxito",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                frm.reset();
                                                cargarventa();
                                            } else if (res === 'no_disponible') {
                                                Swal.fire({
                                                    position: "center",
                                                    icon: "error",
                                                    title: "El producto no está disponible",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                frm.reset();
                                                cargarventa();
                                            } else if (typeof res === 'object' && res.status === 'cantidad_insuficiente') {
                                                Swal.fire({
                                                    position: "center",
                                                    icon: "error",
                                                    title: "Cantidad insuficiente",
                                                    text: `Lo sentimos, solo se encuentran ${res.disponible} disponibles.`,
                                                    showConfirmButton: true,
                                                    confirmButtonText: "Ok"
                                                });
                                                frm.reset();
                                                cargarventa();
                                            } else if (res === 'descuento_incorrecto') {
                                                Swal.fire({
                                                    position: "center",
                                                    icon: "error",
                                                    title: "Descuento incorrecto",
                                                    text: "El descuento debe ser de números positivos",
                                                    showConfirmButton: true,
                                                    confirmButtonText: "Ok"
                                                });
                                                frm.reset();
                                                cargarventa();
                                            } else {
                                                alert('Error: ' + res);
                                            }
                                        } catch (error) {
                                            console.error("Error al parsear JSON:", error);
                                            console.log("Respuesta del servidor:", this.responseText);
                                        }
                                    } else {
                                        console.error("Error en la solicitud:", this.status, this.statusText);
                                        console.log("Respuesta del servidor:", this.responseText);
                                    }
                                };
                            } else if (resVerificar === 'no_modificable') {
                                // El producto no puede ser modificado
                                Swal.fire({
                                    position: "center",
                                    icon: "error",
                                    title: "El producto no puede ser modificado porque la cantidad ya está al máximo",
                                    showConfirmButton: true,
                                    confirmButtonText: "Ok"
                                });
                                frm.reset();
                            } else {
                                alert('Error en verificación: ' + resVerificar);
                            }
                        } catch (error) {
                            console.error("Error al parsear JSON (verificación):", error);
                            console.log("Respuesta del servidor:", this.responseText);
                        }
                    } else {
                        console.error("Error en la solicitud de verificación:", this.status, this.statusText);
                        console.log("Respuesta del servidor:", this.responseText);
                    }
                };
            } else {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "La cantidad debe ser un número positivo y el producto debe existir",
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        } else {
            console.error("Error: Al menos uno de los elementos no existe en el DOM.");
        }
    } else {
        console.error("Error: El formulario 'frmventa' no existe en el DOM.");
    }
}

//Funcion para guardar los productos cuando se le de click a el boton agregar producto en la tabla
function cargarventa()
{
    const url = base_url + "ventas/listar";
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {

            const res = JSON.parse(this.responseText);    
            let html = '';
            res['detalle'].forEach(row => {
                html += `<tr>
                    <td>${row['id_prod']}</td>
                    <td>${row['nom_prod']}</td>
                    <td>${row['precio_prod']}</td>
                    <td>${row['cantidad']}</td>
                    <td>${row['descuento']}</td>
                    <td>${row['sub_total']}</td>
                    <td>
                        <button class="btn btn-danger" type="button" onclick="deleteventa(${row['id_prod']})"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>`;
            });
            document.getElementById("tblVenta").innerHTML = html; 
            document.getElementById("total").value = formatearNumero(res['total']['TOTAL']);

            // Verificar si DataTables ya está aplicado a la tabla
            if (!$.fn.DataTable.isDataTable('#tablaventas')) {
                // Si DataTables no está aplicado, entonces inicializarlo
                $('#tablaventas').DataTable({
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
            }
        }
    }
}
document.addEventListener("DOMContentLoaded", function() 
{
    cargarventa();
});

//Funcion para eliminar un producto agregado a la tabla 
function deleteventa(id_prod) 
{
    Swal.fire({
        title: "¿Está seguro de eliminar el producto?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si",
        cancelButtonText: "No"
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "ventas/delete/"+id_prod;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);    
                    if (res == 'ok') {
                        Swal.fire({
                            position: "center",
                            icon: "success",
                            title: "Producto eliminado",
                            showConfirmButton: false,
                            timer: 1500
                        });
                        cargarventa()
                    }else{
                        Swal.fire({
                            position: "center",
                            icon: "error",
                            title: "Error al eliminar el producto",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                }
            }
        }
    });
}

//Validaciones campos precio pagado, cedula, telefono, cantidad y descuento
document.addEventListener('DOMContentLoaded', () => {
    const validateNumberInput = (event) => {
        const input = event.target;
        const value = input.value;

        // Si el valor contiene caracteres no numéricos, mostrar alerta y limpiar el campo
        if (/[^0-9.-]/.test(value)) {
            Swal.fire({
                title: "Error!",
                text: "Por favor, ingresa solo números.",
                icon: "error"
            });
            input.value = value.replace(/[^0-9]/g, '');
        }
    };

    document.getElementById('Precio_pagado').addEventListener('input', validateNumberInput);
    document.getElementById('cedula').addEventListener('input', validateNumberInput);
    document.getElementById('telefono').addEventListener('input', validateNumberInput);
    document.getElementById('cantidad').addEventListener('input', validateNumberInput);
});

//Validaciones de correo
function validarCorreo(email) {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailRegex.test(email);
}
function validarTLD(correo) {
    const tlds = ['.com', '.org', '.net', '.info', '.biz', '.edu', '.gov', '.us', '.co', '.tv', '.mil', '.name', '.pro']; // Puedes agregar más TLDs si es necesario
    return tlds.some(tld => correo.endsWith(tld));
}
function validarCaracteres(correo) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(correo) && !/[^\w\.\-@]/.test(correo);
}

//Funcion para calcular el total final y guardarlo en la base de datos
function generarcompra() {
    const precioPagado = document.getElementById('Precio_pagado').value.trim();
    const total = document.getElementById('total').value.trim();  // Asumiendo que tienes un elemento con id 'Total' que contiene el total
      
    if (precioPagado === '' || total === '') {
        Swal.fire({
            title: "Error!",
            text: "Todos los campos deben estar completos",
            icon: "error"
        });
        return;
    }

    const correo = document.getElementById('correo').value.trim();
    if (correo === '' || !validarCorreo(correo) || !validarCaracteres(correo)) {
      Swal.fire({
        title: "El correo electrónico no es válido!",
        text: "Verifique que el correo ingresado tenga un @ y un dominio valido como '.com' y no contenga caracteres especiales",
        icon: "error"
      });
      return;
    }
    if (!validarTLD(correo)) {
        Swal.fire({
          title: "El correo electrónico no es válido!",
          text: "El dominio no es válido. Por favor, verifique que el correo ingresado tenga un dominio válido, como '.com', '.edu', etc.",
          icon: "error"
        });
        return;
    }
   
    if (parseFloat(precioPagado.replace(/\./g, '')) < parseFloat(total.replace(/\./g, ''))) {
        Swal.fire({
            title: "Error!",
            text: "El precio pagado no puede ser menor que el total",
            icon: "error"
        }).then(() => {
            document.getElementById('formulariocalculartotal').reset();
        });
        return;
    }

    Swal.fire({
        title: "¿Está seguro de realizar la venta?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí",
        cancelButtonText: "No"
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "ventas/registrarcompra";
            const http = new XMLHttpRequest();
            http.open("POST", url, true);
            http.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            const data = `Precio_pagado=${document.getElementById('Precio_pagado').value}&devuelta=${document.getElementById('valor_devuelto').value}&cliente=${document.getElementById('cliente').value}&cedula=${document.getElementById('cedula').value}&telefono=${document.getElementById('telefono').value}&correo=${document.getElementById('correo').value}&tipo_venta=${document.getElementById('tipo_venta').value}&id_metodo_pago=${document.getElementById('metodo_pago').value}`;
            
            http.send(data);
            http.onreadystatechange = function() {
                if (this.readyState === 4) {
                    if (this.status === 200) {
                        console.log(this.responseText);
                        const res = JSON.parse(this.responseText);
                        if (res.message.msg === 'ok') {
                            Swal.fire({
                                position: "center",
                                icon: "success",
                                title: "Venta realizada con éxito",
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                document.getElementById('formulariocalculartotal').reset();
                                enviarCorreo(res.message.id_compra);
                                const ruta = base_url + 'ventas/generarPdf/' + res.message.id_compra;
                                window.open(ruta, '_blank');
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                position: "center",
                                icon: "error",
                                title: res.error || res.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            document.getElementById('formulariocalculartotal').reset();
                        }
                    }
                }
            };
        }
    });
}

function enviarCorreo(id_compra) {
    const url = base_url + "ventas/enviarCorreo";
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    const data = `id_compra=${id_compra}`;
    
    http.send(data);
    http.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            const res = JSON.parse(this.responseText);
            if (res.message) {
                console.log("Correo enviado con éxito");
            } else {
                console.error("Error al enviar el correo:", res.error);
            }
        }
    };
}

function formatearPrecio(event, inputId) 
{
    const precioInput = document.getElementById(inputId);
    const valorSinFormatear = precioInput.value.replace(/\./g, '');
    const valorFormateado = formatearNumero(valorSinFormatear);
    precioInput.value = valorFormateado;
}
document.getElementById('Precio_pagado').addEventListener('input', function(event) 
{
    formatearPrecio(event, 'Precio_pagado');
});