@extends('layouts.app')

@section('title', 'Institutos')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Lista de Institutos</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('institutos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Instituto
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de institutos -->
    <div class="card">
        <div class="card-body">
            @if($instituto->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>CLAVE CENTRO SEIT</th>
                                <th>RFC DIRECTOR</th>
                                <th>RFC SUBADMINISTRATIVO</th>
                                <th>RFC SUBACADEMICO</th>
                                <th>RFC SUBPLANEACION</th>
                                <th>RFC JEFE RECURSOS HUMANOS</th>
                                <th>RFC JEFE ESCOLARES</th>
                                <td>ACCIONES</td>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($instituto as $instituto)
                                <tr>
                                    <td>{{ $instituto->id }}</td>
                                    <td>{{ $instituto->clave_centro_seit }}</td>
                                    <td>{{ $instituto->rfc_director}}</td>
                                    <td>{{ $instituto->rfc_subadmvo}}</td>
                                    <td>{{ $instituto->rfc_subacademico}}</td>
                                    <td>{{ $instituto->rfc_subplaneacion}}</td>
                                    <td>{{ $instituto->rfc_jrechum}}</td>
                                    <td>{{ $instituto->rfc_jescolares}}</td>
                                    
                                    
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('institutos.show', $instituto->id) }}" 
                                                class="btn btn-sm btn-info" 
                                                title="Ver detalle">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>

                                            <a href="{{ route('institutos.edit', $instituto->id) }}" 
                                                class="btn btn-sm btn-warning"
                                                title="Editar">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>

                                            <form action="{{ route('institutos.destroy', $instituto->id) }}" 
                                                method="POST" 
                                                class="d-inline">
                                             @csrf
                                             @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Eliminar"
                                                    onclick="return confirm('¿Está seguro de eliminar el instituto {{ $instituto->id }}?')">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                         </form>
                                    </div>
                                </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay institutos registrados.
                    <a href="{{ route('institutos.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
