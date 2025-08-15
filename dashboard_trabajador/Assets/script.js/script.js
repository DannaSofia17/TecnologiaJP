function preview(e) {
    const file = e.target.files[0];
    const urlTmp = URL.createObjectURL(file);
    document.getElementById("img-preview").src = urlTmp;
    document.getElementById("icon-image").classList.add("d-none");
    document.getElementById("icon-cerrar").innerHTML = '<button class="btn btn-danger" onclick="deleteImg()"><i class="bx bx-x"></i></button>';

    // Guardar el nombre de la imagen anterior para eliminarla en el servidor
    const fotoActual = document.getElementById("foto_actual").value;
    if (fotoActual && fotoActual !== "default.png") {
        document.getElementById("imagen_a_eliminar").value = fotoActual;
    }
}

function deleteImg() {
    document.getElementById("icon-cerrar").innerHTML = '';
    document.getElementById("icon-image").classList.remove("d-none");
    document.getElementById("img-preview").src = '';
    document.getElementById("imagen").value = '';

    // Marcar la imagen actual para eliminarla en el servidor
    const fotoActual = document.getElementById("foto_actual").value;
    if (fotoActual && fotoActual !== "default.png") {
        document.getElementById("imagen_a_eliminar").value = fotoActual;
        document.getElementById("foto_actual").value = '';
    }
}