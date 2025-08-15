document.addEventListener('DOMContentLoaded', function() {
    fetch('colombia_info.json')
        .then(response => response.json())
        .then(data => {
            const departamentoSelect = document.getElementById('c_departamento');
            const municipioSelect = document.getElementById('c_municipio');

            // Llenar el selector de departamentos
            for (let departamento in data) {
                let option = document.createElement('option');
                option.value = departamento;
                option.textContent = departamento;
                departamentoSelect.appendChild(option);
            }

            // Manejar cambios en el departamento seleccionado
            departamentoSelect.addEventListener('change', function() {
                const selectedDepartamento = this.value;
                municipioSelect.innerHTML = '<option value="">Seleccione un municipio</option>';

                if (selectedDepartamento in data) {
                    data[selectedDepartamento].forEach(municipio => {
                        let option = document.createElement('option');
                        option.value = municipio;
                        option.textContent = municipio;
                        municipioSelect.appendChild(option);
                    });
                }
            });
        })
        .catch(error => console.error('Error:', error));
});