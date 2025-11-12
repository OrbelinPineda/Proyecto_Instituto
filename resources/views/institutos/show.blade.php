@extends('layouts.app')

@section('title', 'Detalle del instituto')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalle del Instituto</h4>
                    <div>
                        <a href="{{ route('institutos.edit', $instituto->id) }}" 
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('institutos.index') }}" 
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%" class="bg-light">ID</th>
                                <td>{{ $instituto->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Clave Centro SEIT</th>
                                <td>{{ $instituto->clave_centro_seit ?? 'N/A' }}</td>
                            </tr>
                            
                            <!-- Sección de RFCs -->
                            <tr class="table-secondary">
                                <th colspan="2" class="text-center"><strong>RFC del Personal</strong></th>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Director</th>
                                <td>{{ $instituto->rfc_director ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Subdirector Administrativo</th>
                                <td>{{ $instituto->rfc_subadmvo ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Subdirector Académico</th>
                                <td>{{ $instituto->rfc_subacademico ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Subdirector de Planeación</th>
                                <td>{{ $instituto->rfc_subplaneacion ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Jefe de Recursos Humanos</th>
                                <td>{{ $instituto->rfc_jrechum ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">RFC Jefe de Servicios Escolares</th>
                                <td>{{ $instituto->rfc_jescolares ?? 'N/A' }}</td>
                            </tr>
                            
                            <!-- Sección de Directores y Firmas -->
                            <tr class="table-secondary">
                                <th colspan="2" class="text-center"><strong>Información de Directores y Firmas</strong></th>
                            </tr>
                            <tr>
                                <th class="bg-light">Director Personal SEIT</th>
                                <td>{{ $instituto->director_per_seit ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Firma Personal SEIT</th>
                                <td>{{ $instituto->firma_per_seit ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Director DGIT</th>
                                <td>{{ $instituto->director_dgit ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Firma DGIT</th>
                                <td>{{ $instituto->firma_dgit ?? 'N/A' }}</td>
                            </tr>
                            
                            <!-- Timestamps -->
                            <tr class="table-secondary">
                                <th colspan="2" class="text-center"><strong>Información del Sistema</strong></th>
                            </tr>
                            <tr>
                                <th class="bg-light">Creado</th>
                                <td>{{ $instituto->created_at ? $instituto->created_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i'): 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Última Actualización</th>
                                <td>{{ $instituto->updated_at ? $instituto->updated_at->setTimezone('America/Mexico_City')->format('d/m/Y H:i'): 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Botón de eliminar -->
                    <div class="mt-3">
                        <form action="{{ route('institutos.destroy', $instituto->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Está seguro de eliminar este instituto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Instituto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
