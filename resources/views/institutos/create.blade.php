@extends('layouts.app')

@section('title', 'Nuevo Instituto')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nuevo Instituto</h4>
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
                    <form action="{{ route('institutos.store') }}" method="POST">
                        @csrf
                        
                        <!-- Clave Instituto -->
                        <div class="mb-3">
                            <label for="clave_instituto" class="form-label">
                                Clave Instituto <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('clave_instituto') is-invalid @enderror" 
                                id="clave_instituto" 
                                name="clave_instituto" 
                                value="{{ old('clave_instituto') }}"
                                placeholder="Ej: 12BK003"
                                required>
                            @error('clave_instituto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- clave_centro_seit -->
                        <div class="mb-3">
                            <label for="clave_centro_seit" class="form-label">
                                clave centro seit <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('clave_centro_seit') is-invalid @enderror" 
                                id="clave_centro_seit" 
                                name="clave_centro_seit" 
                                value="{{ old('clave_centro_seit') }}"
                                placeholder="Ej: 983HP44"
                                required>
                            @error('clave_centro_seit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_director -->
                        <div class="mb-3">
                            <label for="rfc_director" class="form-label">
                                rfc director <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_director') is-invalid @enderror" 
                                id="rfc_director" 
                                name="rfc_director" 
                                value="{{ old('rfc_director') }}"
                                required>
                            @error('rfc_director')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_subadmvo -->
                        <div class="mb-3">
                            <label for="rfc_subadmvo" class="form-label">
                                rfc subadmvo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_subadmvo') is-invalid @enderror" 
                                id="rfc_subadmvo" 
                                name="rfc_subadmvo" 
                                value="{{ old('rfc_subadmvo') }}"
                                required>
                            @error('rfc_subadmvo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_subacademico -->
                        <div class="mb-3">
                            <label for="rfc_subacademico" class="form-label">
                                rfc subacademico <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_subacademico') is-invalid @enderror" 
                                id="rfc_subacademico" 
                                name="rfc_subacademico" 
                                value="{{ old('rfc_subacademico') }}"
                                placeholder="Ej: FPRG2029310HP"
                                required>
                            @error('rfc_subacademico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_subplaneacion -->
                        <div class="mb-3">
                            <label for="rfc_subplaneacion" class="form-label">
                                rfc subplaneacion <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_subplaneacion') is-invalid @enderror" 
                                id="rfc_subplaneacion" 
                                name="rfc_subplaneacion" 
                                value="{{ old('rfc_subplaneacion') }}"
                                placeholder="Ej: SPED098702JK2"
                                required>
                            @error('rfc_subplaneacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_jrechum -->
                        <div class="mb-3">
                            <label for="rfc_jrechum" class="form-label">
                                rfc jrechum <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_jrechum') is-invalid @enderror" 
                                id="rfc_jrechum" 
                                name="rfc_jrechum" 
                                value="{{ old('rfc_jrechum') }}"
                                placeholder="Ej: WPJR902952RD9"
                                required>
                            @error('rfc_jrechum')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- rfc_jescolares -->
                        <div class="mb-3">
                            <label for="rfc_jescolares" class="form-label">
                                rfc jescolares <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('rfc_jescolares') is-invalid @enderror" 
                                id="rfc_jescolares" 
                                name="rfc_jescolares" 
                                value="{{ old('rfc_jescolares') }}"
                                placeholder="Ej: CDRG900910FP2"
                                required>
                            @error('rfc_jescolares')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- director_per_seit -->
                        <div class="mb-3">
                            <label for="director_per_seit" class="form-label">
                                director per seit <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('director_per_seit') is-invalid @enderror" 
                                id="director_per_seit" 
                                name="director_per_seit" 
                                value="{{ old('director_per_seit') }}"
                                placeholder="Ej: KFPW9201539CF3"
                                required>
                            @error('director_per_seit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- firma_per_seit -->
                        <div class="mb-3">
                            <label for="firma_per_seit" class="form-label">
                                firma per seit <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('firma_per_seit') is-invalid @enderror" 
                                id="firma_per_seit" 
                                name="firma_per_seit" 
                                value="{{ old('firma_per_seit') }}"
                                required>
                            @error('firma_per_seit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- director_dgit -->
                        <div class="mb-3">
                            <label for="director_dgit" class="form-label">
                                director dgit <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('director_dgit') is-invalid @enderror" 
                                id="director_dgit" 
                                name="director_dgit" 
                                value="{{ old('director_dgit') }}"
                                required>
                            @error('director_dgit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- firma_dgit -->
                        <div class="mb-3">
                            <label for="firma_dgit" class="form-label">
                                firma dgit <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('firma_dgit') is-invalid @enderror" 
                                id="firma_dgit" 
                                name="firma_dgit" 
                                value="{{ old('firma_dgit') }}"
                                required>
                            @error('firma_dgit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('institutos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar Instituto
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
