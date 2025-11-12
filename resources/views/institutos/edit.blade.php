@extends('layouts.app')

@section('title', 'Editar Instituto')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Editar Instituto</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Mostrar errores de validación -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Por favor corrija los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario -->
                    <form action="{{ route('institutos.update', $instituto->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- ID (Solo lectura) -->
                        <div class="mb-3">
                            <label for="id" class="form-label">
                                ID
                            </label>
                            <input 
                                type="text" 
                                class="form-control bg-light" 
                                id="id" 
                                value="{{ $instituto->id }}"
                                readonly
                                disabled>
                            <small class="text-muted">El ID no se puede modificar</small>
                        </div>

                        <!-- Clave Centro SEIT -->
                        <div class="mb-3">
                            <label for="clave_centro_seit" class="form-label">
                                Clave Centro SEIT
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('clave_centro_seit') is-invalid @enderror" 
                                id="clave_centro_seit" 
                                name="clave_centro_seit" 
                                value="{{ old('clave_centro_seit', $instituto->clave_centro_seit) }}"
                                maxlength="10">
                            @error('clave_centro_seit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sección de RFCs -->
                        <h5 class="mt-4 mb-3 text-primary">RFC del Personal</h5>
                        <div class="row">
                            <!-- RFC Director -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_director" class="form-label">
                                    RFC Director
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_director') is-invalid @enderror" 
                                    id="rfc_director" 
                                    name="rfc_director" 
                                    value="{{ old('rfc_director', $instituto->rfc_director) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_director')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RFC Subdirector Administrativo -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_subadmvo" class="form-label">
                                    RFC Subdirector Administrativo
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_subadmvo') is-invalid @enderror" 
                                    id="rfc_subadmvo" 
                                    name="rfc_subadmvo" 
                                    value="{{ old('rfc_subadmvo', $instituto->rfc_subadmvo) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_subadmvo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RFC Subdirector Académico -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_subacademico" class="form-label">
                                    RFC Subdirector Académico
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_subacademico') is-invalid @enderror" 
                                    id="rfc_subacademico" 
                                    name="rfc_subacademico" 
                                    value="{{ old('rfc_subacademico', $instituto->rfc_subacademico) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_subacademico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RFC Subdirector de Planeación -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_subplaneacion" class="form-label">
                                    RFC Subdirector de Planeación
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_subplaneacion') is-invalid @enderror" 
                                    id="rfc_subplaneacion" 
                                    name="rfc_subplaneacion" 
                                    value="{{ old('rfc_subplaneacion', $instituto->rfc_subplaneacion) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_subplaneacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RFC Jefe de Recursos Humanos -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_jrechum" class="form-label">
                                    RFC Jefe de Recursos Humanos
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_jrechum') is-invalid @enderror" 
                                    id="rfc_jrechum" 
                                    name="rfc_jrechum" 
                                    value="{{ old('rfc_jrechum', $instituto->rfc_jrechum) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_jrechum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RFC Jefe de Servicios Escolares -->
                            <div class="col-md-6 mb-3">
                                <label for="rfc_jescolares" class="form-label">
                                    RFC Jefe de Servicios Escolares
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('rfc_jescolares') is-invalid @enderror" 
                                    id="rfc_jescolares" 
                                    name="rfc_jescolares" 
                                    value="{{ old('rfc_jescolares', $instituto->rfc_jescolares) }}"
                                    maxlength="13"
                                    style="text-transform: uppercase;">
                                @error('rfc_jescolares')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Sección de Directores y Firmas -->
                        <h5 class="mt-4 mb-3 text-primary">Información de Directores y Firmas</h5>
                        <div class="row">
                            <!-- Director Personal SEIT -->
                            <div class="col-md-6 mb-3">
                                <label for="director_per_seit" class="form-label">
                                    Director Personal SEIT
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('director_per_seit') is-invalid @enderror" 
                                    id="director_per_seit" 
                                    name="director_per_seit" 
                                    value="{{ old('director_per_seit', $instituto->director_per_seit) }}"
                                    maxlength="80">
                                @error('director_per_seit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Firma Personal SEIT -->
                            <div class="col-md-6 mb-3">
                                <label for="firma_per_seit" class="form-label">
                                    Firma Personal SEIT
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('firma_per_seit') is-invalid @enderror" 
                                    id="firma_per_seit" 
                                    name="firma_per_seit" 
                                    value="{{ old('firma_per_seit', $instituto->firma_per_seit) }}"
                                    maxlength="50">
                                @error('firma_per_seit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Director DGIT -->
                            <div class="col-md-6 mb-3">
                                <label for="director_dgit" class="form-label">
                                    Director DGIT
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('director_dgit') is-invalid @enderror" 
                                    id="director_dgit" 
                                    name="director_dgit" 
                                    value="{{ old('director_dgit', $instituto->director_dgit) }}"
                                    maxlength="80">
                                @error('director_dgit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Firma DGIT -->
                            <div class="col-md-6 mb-3">
                                <label for="firma_dgit" class="form-label">
                                    Firma DGIT
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('firma_dgit') is-invalid @enderror" 
                                    id="firma_dgit" 
                                    name="firma_dgit" 
                                    value="{{ old('firma_dgit', $instituto->firma_dgit) }}"
                                    maxlength="50">
                                @error('firma_dgit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div class="alert alert-info mt-3">
                            <small>
                                <strong>Fecha de creación:</strong> {{ $instituto->created_at->format('d/m/Y H:i') }}<br>
                                <strong>Última actualización:</strong> {{ $instituto->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('institutos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar Instituto
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection