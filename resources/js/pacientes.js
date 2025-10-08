

document.addEventListener('DOMContentLoaded', function () {
    cargarPacientes();
});

// Ejecutar la carga al iniciar la página
document.addEventListener('DOMContentLoaded', cargarSelects);


/**
 * Cargar y mostrar los pacientes en la tabla
* @author Andres Gomez
 */
function cargarPacientes() {
    const apiUrl = '/api/pacientes';
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#tabla-pacientes tbody');
            const mensajeVacio = document.getElementById('mensaje-vacio');
            tbody.innerHTML = '';

            if (data.length === 0) {
                mensajeVacio.style.display = 'block';
                document.getElementById('tabla-pacientes').style.display = 'none';
            } else {
                mensajeVacio.style.display = 'none';
                document.getElementById('tabla-pacientes').style.display = 'table';

                data.forEach((paciente, index) => {
                    const tr = document.createElement('tr');
                    tr.classList.add('text-center');
                    tr.innerHTML = `
                        <td>${paciente.tipo_documento?.nombre || 'N/A'}</td>
                        <td>${paciente.numero_documento}</td>
                        <td>${paciente.nombre1} ${paciente.nombre2 || ''}</td>
                        <td>${paciente.apellido1} ${paciente.apellido2 || ''}</td>
                        <td>${paciente.genero?.nombre || 'N/A'}</td>
                        <td>${paciente.departamento?.nombre || 'N/A'}</td>
                        <td>${paciente.municipio?.nombre || 'N/A'}</td>
                        <td>${paciente.correo || 'Sin correo'}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="verPaciente(${paciente.id})">Editar</button>
                        </td>

                        <td>
                            <button class="btn btn-danger btn-sm" onclick="eliminarPaciente(${paciente.id})">Eliminar</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }
        })
        .catch(err => console.error(err));
}

/**
 * Cargar datos en los selects de departamentos, municipios, géneros y tipos de documento
 * @author Andres Gomez
 */

async function cargarSelects() {

    // Referencias a los selects
    const departamentosSelect = document.querySelector('select[name="departamento_id"]');
    const municipioSelect = document.querySelector('select[name="municipio_id"]');
    const generoSelect = document.querySelector('select[name="genero_id"]');
    const tipoDocumentoSelect = document.querySelector('select[name="tipo_documento_id"]');

    // Llenar un select
    function llenarSelect(select, items) {
        select.innerHTML = '<option value="">Seleccione</option>';
        items.forEach(item => {
            select.innerHTML += `<option value="${item.id}">${item.nombre}</option>`;
        });
    }

    // Cargar Departamentos
    const departamentos = await fetch('/api/departamentos').then(res => res.json());
    llenarSelect(departamentosSelect, departamentos);

    // Cargar Géneros
    const generos = await fetch('/api/generos').then(res => res.json());
    llenarSelect(generoSelect, generos);

    // Cargar Tipos de Documento
    const tiposDocumento = await fetch('/api/tipos-documento').then(res => res.json());
    llenarSelect(tipoDocumentoSelect, tiposDocumento);

    // Evento para cargar Municipios según Departamento
    departamentosSelect.addEventListener('change', async function () {
        municipioSelect.innerHTML = '<option value="">Seleccione</option>';
        if (!this.value) return;
        const municipios = await fetch(`/api/municipios/${this.value}`).then(res => res.json());
        llenarSelect(municipioSelect, municipios);
    });
}

/**
 * Insertar un nuevo registro de paciente
 * @author Andres Gomez
 */

window.insertRegistro = async function () {

    let tipo_documento_id = document.getElementById('tipo_documento_id').value;
    let numero_documento = document.getElementById('numero_documento').value;
    let nombre1 = document.getElementById('nombre1').value;
    let nombre2 = document.getElementById('nombre2').value;
    let apellido1 = document.getElementById('apellido1').value;
    let apellido2 = document.getElementById('apellido2').value;
    let genero_id = document.getElementById('genero_id').value;
    let departamento_id = document.getElementById('departamento_id').value;
    let municipio_id = document.getElementById('municipio_id').value;
    let correo = document.getElementById('correo').value;
    const form = document.getElementById('form-paciente');
    // const pacienteId = form.dataset.pacienteId;

    if (!tipo_documento_id || !numero_documento || !nombre1 || !apellido1 || !genero_id || !departamento_id || !municipio_id) {
        Swal.fire({
            icon: 'warning',
            title: 'Campos incompletos',
            text: 'Por favor complete los campos obligatorios'
        });
        return;
    }

    if (isNaN(numero_documento)) {
        Swal.fire({
            icon: 'warning',
            title: 'Documento inválido',
            text: 'El número de documento debe ser un valor numérico'
        });
        return;
    }


    try {
        let URL = '/api/pacientes';
        let method = 'POST';

        /*  if (pacienteId) {
             URL += `/${pacienteId}`;
             method = 'PUT';
         } */
        const data = new FormData();
        data.append('tipo_documento_id', tipo_documento_id);
        data.append('numero_documento', numero_documento);
        data.append('nombre1', nombre1);
        data.append('nombre2', nombre2);
        data.append('apellido1', apellido1);
        data.append('apellido2', apellido2);
        data.append('genero_id', genero_id);
        data.append('departamento_id', departamento_id);
        data.append('municipio_id', municipio_id);
        data.append('correo', correo);

        const res = await fetch(URL, {
            method: method,
            body: data
        });
        const json = await res.json();
        Swal.fire({
            icon: 'success',
            title: 'Registro exitoso',
            text: 'Paciente creado correctamente'
        });

        form.reset();
        // form.removeAttribute('data-paciente-id');
        var modal = bootstrap.Modal.getInstance(document.getElementById('modalPaciente'));
        modal.hide();
        cargarPacientes();
    } catch (err) {
        console.log(err);
    }

}

/**
 * cargar datos de un paciente en el formulario para editar
 * @author Andres Gomez
 */

window.verPaciente = async function (id) {
    try {
        const res = await fetch(`/api/pacientes/${id}`);
        const json = await res.json();

        if (res.ok) {
            const data = json;

            // Abrir el modal
            const modal = new bootstrap.Modal(document.getElementById('modalPaciente'));
            modal.show();

            // Llenar los campos del formulario
            document.querySelector('select[name="tipo_documento_id"]').value = data.tipo_documento_id;
            document.querySelector('input[name="numero_documento"]').value = data.numero_documento;
            document.querySelector('input[name="nombre1"]').value = data.nombre1;
            document.querySelector('input[name="nombre2"]').value = data.nombre2;
            document.querySelector('input[name="apellido1"]').value = data.apellido1;
            document.querySelector('input[name="apellido2"]').value = data.apellido2;
            document.querySelector('select[name="genero_id"]').value = data.genero_id;
            document.querySelector('select[name="departamento_id"]').value = data.departamento_id;



            // Llenar municipios según el departamento
            if (data.departamento_id) {
                const municipios = await fetch(`/api/municipios/${data.departamento_id}`).then(res => res.json());
                const municipioSelect = document.querySelector('select[name="municipio_id"]');
                llenarSelect(municipioSelect, municipios, data.municipio_id);
            }

            document.querySelector('input[name="correo"]').value = data.correo || '';
            // Guardar el ID del paciente en un atributo data para usar en el update
            document.getElementById('form-paciente').dataset.pacienteId = data.id;
        } else {
            Swal.fire('Error', json.message || 'Paciente no encontrado', 'error');
        }
    } catch (err) {
        console.error(err);
        Swal.fire('Error', 'Ocurrió un error al consultar el paciente', 'error');
    }
}

/**
 * llenar un select con opciones al listar un paciente
 * @author Andres Gomez
 */
function llenarSelect(select, items, selectedId = null) {
    select.innerHTML = '<option value="">Seleccione</option>';
    items.forEach(item => {
        const option = document.createElement('option');
        option.value = item.id;
        option.textContent = item.nombre;
        if (selectedId && selectedId == item.id) option.selected = true;
        select.appendChild(option);
    });
}

/**
 * Eliminar un paciente
 * @author Andres Gomez
 */
window.eliminarPaciente = async function (id) {
    const result = await Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    });

    if (result.isConfirmed) {
        try {
            const res = await fetch(`/api/pacientes/${id}`, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' }
            });

            const json = await res.json();

            if (res.ok) {
                Swal.fire(
                    'Eliminado',
                    json.message || 'Paciente eliminado correctamente',
                    'success'
                );
                cargarPacientes();
            } else {
                Swal.fire('Error', json.message || 'No se pudo eliminar', 'error');
            }
        } catch (err) {
            console.error(err);
            Swal.fire('Error', 'Ocurrió un error al eliminar', 'error');
        }
    }
}


// Filtrar tabla por búsqueda
document.getElementById('busqueda').addEventListener('input', function () {
    const filtro = this.value.toLowerCase();
    document.querySelectorAll('#tabla-pacientes tbody tr').forEach(row => {
        row.style.display = Array.from(row.cells)
            .some(td => td.textContent.toLowerCase().includes(filtro)) ? '' : 'none';
    });
});










