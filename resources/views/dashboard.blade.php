<x-layouts.app :title="__('Pacientes')">
    <div class="container mt-4">
        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Pacientes</h2>
                <div class="d-flex gap-2">
                    <input type="text" id="busqueda" class="form-control" placeholder="Buscar paciente...">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modalPaciente">
                        Agregar
                    </button>
                </div>
            </div>

            <div class="card-body">
                <!-- Mensaje cuando no hay registros -->
                <div id="mensaje-vacio" class="alert alert-warning" style="display:none;">
                    No hay pacientes registrados.
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle text-center" id="tabla-pacientes">
                        <thead class="table-light">
                            <tr>
                                <th>Tipo Documento</th>
                                <th>Número</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Género</th>
                                <th>Departamento</th>
                                <th>Municipio</th>
                                <th>Correo</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal para agregar paciente -->
    <div class="modal fade" id="modalPaciente" tabindex="-1" aria-labelledby="modalPacienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="form-paciente">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPacienteLabel">Agregar Paciente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tipo_documento_id" class="form-label">Tipo de Documento</label>
                                <select name="tipo_documento_id" id="tipo_documento_id" class="form-control" required>
                                    <option value="">Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="numero_documento" class="form-label">Número de Documento</label>
                                <input type="number" name="numero_documento" id="numero_documento" class="form-control" placeholder="1096219871"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="nombre1" class="form-label">Nombre 1</label>
                                <input type="text" name="nombre1" id="nombre1" class="form-control" required placeholder="Ana">
                            </div>
                            <div class="col-md-6">
                                <label for="nombre2" class="form-label">Nombre 2</label>
                                <input type="text" name="nombre2" id="nombre2" class="form-control" placeholder="Maria">
                            </div>

                            <div class="col-md-6">
                                <label for="apellido1" class="form-label">Apellido 1</label>
                                <input type="text" name="apellido1" id="apellido1" class="form-control" required placeholder="Perez">
                            </div>
                            <div class="col-md-6">
                                <label for="apellido2" class="form-label">Apellido 2</label>
                                <input type="text" name="apellido2" id="apellido2" class="form-control" placeholder="Gomez">
                            </div>

                            <div class="col-md-6">
                                <label for="genero_id" class="form-label">Género</label>
                                <select name="genero_id" id="genero_id" class="form-control" required>
                                    <option value="">Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="departamento_id" class="form-label">Departamento</label>
                                <select name="departamento_id" id="departamento_id" class="form-control" required>
                                    <option value="">Seleccione</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="municipio_id" class="form-label">Municipio</label>
                                <select name="municipio_id" id="municipio_id" class="form-control" required>
                                    <option value="">Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="correo" class="form-label">Correo</label>
                                <input type="email" name="correo" id="correo" class="form-control" placeholder="ejemplo@correo.com">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-primary" onclick="insertRegistro()">Guardar
                            Paciente</button>

                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Modal Documentación API -->
    <div class="modal fade" id="modalApiDocs" tabindex="-1" aria-labelledby="modalApiDocsLabel" aria-hidden="true"
        data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalApiDocsLabel">Documentación API</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Listar Pacientes (GET)</h6>
                    <pre>
GET /api/pacientes
Respuesta:
[
   "id": 1,
        "tipo_documento_id": 1,
        "numero_documento": "85084929",
        "nombre1": "Elsa",
        "nombre2": null,
        "apellido1": "Osinski",
        "apellido2": null,
        "genero_id": 1,
        "departamento_id": 3,
        "municipio_id": 5,
        "correo": "ulangosh@example.org",
        "created_at": "2025-10-08T00:59:31.000000Z",
        "updated_at": "2025-10-08T00:59:31.000000Z",
        "tipo_documento": {
            "id": 1,
            "nombre": "Cédula de ciudadanía",
            "created_at": "2025-10-08T00:59:31.000000Z",
            "updated_at": "2025-10-08T00:59:31.000000Z"
        },
        "genero": {
            "id": 1,
            "nombre": "Masculino",
            "created_at": "2025-10-08T00:59:31.000000Z",
            "updated_at": "2025-10-08T00:59:31.000000Z"
        },
        "departamento": {
            "id": 3,
            "nombre": "Santander",
            "created_at": null,
            "updated_at": null
        },
        "municipio": {
            "id": 5,
            "departamento_id": 3,
            "nombre": "Bucaramanga",
            "created_at": "2025-10-08T00:59:31.000000Z",
            "updated_at": "2025-10-08T00:59:31.000000Z"
        }
    },
]
                </pre>

                    <h6>2. Crear Paciente (POST)</h6>
                    <pre>
POST /api/pacientes
Body (JSON):
{
  "tipo_documento_id": 1,
  "numero_documento": "98765432",
  "nombre1": "Ana",
  "nombre2": "María",
  "apellido1": "Gómez",
  "apellido2": "Lopez",
  "genero_id": 2,
  "departamento_id": 2,
  "municipio_id": 5,
  "correo": "ana@example.com"
}
Respuesta:
{
    "message": "Paciente creado",
    "data": { ... }
}
                </pre>

                    <h6>3. Ver Paciente (GET)</h6>
                    <pre>
GET /api/pacientes/{id}
Respuesta:
{
    "id": 2,
    "nombre1": "Ana",
    ...
}
                </pre>

                    <h6>4. Actualizar Paciente (PUT)</h6>
                    <pre>
PUT /api/pacientes/{id}
Body (JSON):
{
  "nombre1": "Ana Carolina",
  "correo": "ana.carolina@example.com"
}
Respuesta:
{
    "message": "Paciente actualizado",
    "data": { ... }
}
                </pre>

                    <h6>5. Eliminar Paciente (DELETE)</h6>
                    <pre>
DELETE /api/pacientes/{id}
Respuesta:
{
    "message": "Paciente eliminado"
}
                </pre>
                </div>
            </div>
        </div>
    </div>


</x-layouts.app>