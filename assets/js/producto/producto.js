// Toggle
// Constantes Toggle Titles
const toggleDescription = document.querySelector(
	'.title-description'
);
const toggleAdditionalInformation = document.querySelector(
	'.title-additional-information'
);
const toggleReviews = document.querySelector('.title-reviews');

// Constantes Contenido Texto
const contentDescription = document.querySelector(
	'.text-description'
);
const contentAdditionalInformation = document.querySelector(
	'.text-additional-information'
);
const contentReviews = document.querySelector('.text-reviews');

// Funciones Toggle
toggleDescription.addEventListener('click', () => {
	contentDescription.classList.toggle('hidden');
});

toggleAdditionalInformation.addEventListener('click', () => {
	contentAdditionalInformation.classList.toggle('hidden');
});

toggleReviews.addEventListener('click', () => {
	contentReviews.classList.toggle('hidden');
});

//-----------------------------------------------------------------------


size.getElementById("click", validar_precio)

function validar_precio(rom_p) {

    var precio;

    switch (rom_p) {
        case "16GB":
            precio = "$ 320.000";
        break;
    }
    
    return precio;
}

function llamado(){
    var lista = document.getElementById("size");
    
    // Obtener el índice de la opción que se ha seleccionado
    var indiceSeleccionado = lista.selectedIndex;
    // Con el índice y el array "options", obtener la opción seleccionada
    var opcionSeleccionada = lista.options[indiceSeleccionado];
    
    // Obtener el valor y el texto de la opción seleccionada
    var textoSeleccionado = opcionSeleccionada.text;
    var valorSeleccionado = opcionSeleccionada.value;
    
    document.getElementById('precio').innerHTML=valorSeleccionado

}

/*--------------------------------------------------------------------------------------------------------------------------------------------------*/

/*----- VALIDACIONES-----*/

function carro(){
    alert('El producto no puede ser ingresado al carro de compras, por favor inicia sesion para que pueda ser ingresado')
    
}

function carro(event) {
    event.preventDefault(); // Prevenir la acción predeterminada del enlace
    // Aquí puedes realizar cualquier acción que desees antes de redirigir
    // Finalmente, redirigir al usuario
    window.location.href = '../../usuario/carrito/cart.php';
}