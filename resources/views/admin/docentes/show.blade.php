@extends('adminlte::page')

@section('content_header')
    <h1><b>Detalle del Docente</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Información Personal y Laboral</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Datos Personales</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">DNI</label>
                                        <p>{{ $docente->persona->dni }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Nombres</label>
                                        <p>{{ $docente->persona->nombres }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Apellidos</label>
                                        <p>{{ $docente->persona->apellidos }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Fecha de Nacimiento</label>
                                        <p>{{ \Carbon\Carbon::parse($docente->persona->fecha_nacimiento)->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Edad</label>
                                        <p>{{ \Carbon\Carbon::parse($docente->persona->fecha_nacimiento)->age }} años</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Género</label>
                                        <p>
                                            @if($docente->persona->genero == 'M')
                                                Masculino
                                            @elseif($docente->persona->genero == 'F')
                                                Femenino
                                            @else
                                                Otro
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Dirección</label>
                                        <p>{{ $docente->persona->direccion ?? 'No especificada' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Teléfono</label>
                                        <p>{{ $docente->persona->telefono ?? 'No especificado' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Teléfono de Emergencia</label>
                                        <p>{{ $docente->persona->telefono_emergencia ?? 'No especificado' }}</p>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-3">Datos Laborales</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Código Docente</label>
                                        <p><strong>{{ $docente->codigo_docente }}</strong></p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Especialidad</label>
                                        <p>{{ $docente->especialidad ?? 'No especificada' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Fecha de Contratación</label>
                                        <p>{{ \Carbon\Carbon::parse($docente->fecha_contratacion)->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Años de Servicio</label>
                                        <p>{{ \Carbon\Carbon::parse($docente->fecha_contratacion)->diffInYears() }} años</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Tipo de Contrato</label>
                                        <p>
                                            @if($docente->tipo_contrato == 'Nombrado')
                                                <span class="badge badge-success">{{ $docente->tipo_contrato }}</span>
                                            @elseif($docente->tipo_contrato == 'Contratado')
                                                <span class="badge badge-info">{{ $docente->tipo_contrato }}</span>
                                            @else
                                                <span class="badge badge-warning">{{ $docente->tipo_contrato }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Estado</label>
                                        <p>
                                            @if($docente->persona->estado == 'Activo')
                                                <span class="badge badge-success">Activo</span>
                                            @else
                                                <span class="badge badge-danger">Inactivo</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($docente->persona->foto_perfil)
                                    <img src="{{ asset('storage/'.$docente->persona->foto_perfil) }}" 
                                         alt="Foto de {{ $docente->persona->nombres }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px;">
                                @else
                                    <div class="bg-light p-5 rounded">
                                        <i class="fas fa-user fa-5x text-muted"></i>
                                        <p class="text-muted mt-2">Sin foto</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ route('admin.docentes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                                <a href="#" class="btn btn-success" data-toggle="modal" 
                                   data-target="#editDocenteModal{{ $docente->id }}">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop