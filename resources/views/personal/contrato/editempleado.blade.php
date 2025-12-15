@extends('layouts.app')
@section('plugins.Select2', true)
@section('plugins.Select2Bootstrap4', true)

@php
    use Illuminate\Support\Facades\Crypt;
    $tokenUser = Crypt::encryptString($empleado->id);
@endphp

@section('content')
<div class="container">
  {{-- ALERTAS --}}
  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('ok') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-12">

      {{-- CARD DATOS PERSONALES --}}
      <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">
                <i class="fas fa-user-edit mr-2"></i> Editar datos del empleado
            </h3>

            {{-- BOTÓN: ABRIR MODAL DE NUEVO CONTRATO --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <!-- BOTÓN VOLVER -->
                <a href="{{ route('contratos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Volver
                </a>

                <!-- BOTÓN AÑADIR CONTRATO (abre modal) -->
                <button type="button"
                        class="btn btn-primary btn-sm"
                        data-toggle="modal"
                        data-target="#modalNuevoContrato">
                    <i class="fas fa-file-signature mr-1"></i> Añadir contrato
                </button>

            </div>
        </div>

        

        <div class="card-body">
          <form method="POST" action="{{ route('empleados.update', $empleado->id) }}">
            @csrf
            @method('PUT')

            {{-- ====== SECCIÓN 1: IDENTIFICACIÓN ====== --}}
            <h5 class="text-primary mb-3">1. Identificación</h5>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Nombres y Apellidos</label>
              <div class="col-md-9">
                <div class="row">
                  <div class="col-md-4 mb-2 mb-md-0">
                    <input id="name" type="text"
                          class="form-control @error('name') is-invalid @enderror"
                          name="name" value="{{ old('name',$empleado->name) }}" required placeholder="Nombres">
                    @error('name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-4 mb-2 mb-md-0">
                    <input id="firstname" type="text"
                          class="form-control @error('firstname') is-invalid @enderror"
                          name="firstname" value="{{ old('firstname',$empleado->firstname) }}" required placeholder="Apellido paterno">
                    @error('firstname')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-4">
                    <input id="lastname" type="text"
                          class="form-control @error('lastname') is-invalid @enderror"
                          name="lastname" value="{{ old('lastname',$empleado->lastname) }}" required placeholder="Apellido materno">
                    @error('lastname')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label for="email" class="col-md-3 col-form-label text-md-end">Correo electrónico</label>
              <div class="col-md-5">
                <input id="email" type="email"
                      class="form-control @error('email') is-invalid @enderror"
                      name="email" value="{{ old('email',$empleado->email) }}" required>
                @error('email')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>

              <label for="tipo" class="col-md-1 col-form-label text-md-end">Rol / Tipo</label>
              <div class="col-md-3">
                <select id="tipo" name="tipo" class="form-control @error('tipo') is-invalid @enderror">
                  @foreach (['tecnico'=>'Técnico','coordinador'=>'Coordinador','gestion'=>'Gestión','contabilidad'=>'Contabilidad','admin'=>'Administrador','superadmin'=>'Superadmin'] as $val=>$text)
                    <option value="{{ $val }}" {{ old('tipo',$empleado->tipo)==$val?'selected':'' }}>{{ $text }}</option>
                  @endforeach
                </select>
                @error('tipo')<span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            {{-- Password opcional --}}
            <div class="row mb-3">
              <label for="password" class="col-md-3 col-form-label text-md-end">Contraseña (opcional)</label>
              <div class="col-md-4">
                <input id="password" type="password"
                      class="form-control @error('password') is-invalid @enderror"
                      name="password" placeholder="Dejar en blanco para no cambiar">
                @error('password')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>

              <label for="password-confirm" class="col-md-1 col-form-label text-md-end">Confirmar</label>
              <div class="col-md-4">
                <input id="password-confirm" type="password"
                      class="form-control"
                      name="password_confirmation">
              </div>
            </div>

            {{-- ====== SECCIÓN 2: DOCUMENTO ====== --}}
            <hr>
            <h5 class="text-primary mb-3">2. Documento de identidad</h5>

            <div class="row mb-3"> 
              <label class="col-md-3 col-form-label text-md-end">Documento / Expedido</label>

              <div class="col-md-9">
                <div class="row">

                  {{-- Tipo de documento --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="tipo_doc" name="tipo_doc"
                            class="form-control @error('tipo_doc') is-invalid @enderror"
                            onchange="toggleTipoDoc()">
                      <option value="ci" {{ old('tipo_doc',$empleado->tipo_doc)=='ci' ? 'selected' : '' }}>CI</option>
                      <option value="ci_extranjero" {{ old('tipo_doc',$empleado->tipo_doc)=='ci_extranjero' ? 'selected' : '' }}>CI extranjero</option>
                      <option value="pasaporte" {{ old('tipo_doc',$empleado->tipo_doc)=='pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                    </select>
                    @error('tipo_doc')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  {{-- Número de documento --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <input id="ci" type="text" name="ci"
                          class="form-control @error('ci') is-invalid @enderror"
                          value="{{ old('ci',$empleado->ci) }}" required>
                    @error('ci')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  {{-- Expedido --}}
                  @php
                    $tipoDocOld = old('tipo_doc',$empleado->tipo_doc ?? 'ci');
                  @endphp
                  <div class="col-md-4" id="exp_col"
                      style="display: {{ $tipoDocOld=='ci' ? 'block' : 'none' }};">
                    <select id="exp" name="exp"
                            class="form-control @error('exp') is-invalid @enderror" {{ $tipoDocOld=='ci' ? '' : 'disabled' }} >
                      @foreach (['PT'=>'Potosí','LP'=>'La Paz','OR'=>'Oruro','CH'=>'Chuquisaca','CBBA'=>'Cochabamba','PD'=>'Pando','TJA'=>'Tarija','BE'=>'Beni','SCZ'=>'Santa Cruz'] as $val=>$text)
                        <option value="{{ $val }}" {{ old('exp',$empleado->exp)==$val?'selected':'' }}>{{ $text }}</option>
                      @endforeach
                    </select>
                    @error('exp')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                </div>
              </div>
            </div>

            {{-- ====== SECCIÓN 3: CONTACTO Y GENERO ====== --}}
            <hr>
            <h5 class="text-primary mb-3">3. Contacto</h5>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Dirección / Teléfono</label>

              <div class="col-md-9">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input id="cua" type="text" name="direccion"
                          class="form-control @error('direccion') is-invalid @enderror"
                          value="{{ old('direccion',$empleado->direccion) }}" placeholder="Dirección">
                    @error('direccion')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-6">
                    <input id="telefono" type="text" name="telefono"
                          class="form-control @error('telefono') is-invalid @enderror"
                          value="{{ old('telefono',$empleado->telefono) }}" required placeholder="Teléfono/Celular">
                    @error('telefono')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Género</label>

              <div class="col-md-6 d-flex align-items-center">
                <div class="form-check mr-4">
                  <input class="form-check-input" type="radio" name="genero" id="genF" value="F"
                        {{ old('genero',$empleado->genero)=='F'?'checked':'' }}>
                  <label class="form-check-label" for="genF">Femenino</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="genero" id="genM" value="M"
                        {{ old('genero',$empleado->genero ?? 'M')=='M'?'checked':'' }}>
                  <label class="form-check-label" for="genM">Masculino</label>
                </div>
              </div>
            </div>

            {{-- ====== SECCIÓN 4: NACIMIENTO Y NACIONALIDAD ====== --}}
            <hr>
            <h5 class="text-primary mb-3">4. Nacionalidad y nacimiento</h5>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Nacionalidad</label>

              <div class="col-md-9">
                <div class="row">
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="nacionalidad" name="nacionalidad"
                            class="form-control @error('nacionalidad') is-invalid @enderror"
                            onchange="toggleDescNac(this)">
                      <option value="Bolivia" {{ old('nacionalidad',$empleado->nacionalidad ?? 'Bolivia')=='Bolivia'?'selected':'' }}>
                        Boliviana
                      </option>
                      <option value="Ex" {{ old('nacionalidad',$empleado->nacionalidad)=='Ex'?'selected':'' }}>
                        Extranjera
                      </option>
                    </select>
                    @error('nacionalidad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-8" id="descrip_nac_col"
                      style="display: {{ old('nacionalidad',$empleado->nacionalidad)=='Ex'?'block':'none' }};">
                    <input id="descrip_nac" type="text" name="descrip_nac"
                          class="form-control @error('descrip_nac') is-invalid @enderror"
                          value="{{ old('descrip_nac',$empleado->descrip_nac) }}" placeholder="País / Nro. doc. / detalle">
                    @error('descrip_nac')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Fecha de nacimiento / Edad</label>
              <div class="col-md-9">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                          class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                          value="{{ old('fecha_nacimiento',$empleado->fecha_nacimiento) }}" oninput="calcEdad(this)">
                    @error('fecha_nacimiento')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-6">
                    <input id="edad" type="number" name="edad"
                          class="form-control @error('edad') is-invalid @enderror"
                          value="{{ old('edad',$empleado->edad) }}" readonly>
                    @error('edad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- ====== SECCIÓN 5: DISCAPACIDAD / JUBILACIÓN / AFP / CAJA ====== --}}
            <hr>
            <h5 class="text-primary mb-3">5. Situación laboral y previsión</h5>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">¿Discapacidad?</label>

              <div class="col-md-9">
                <div class="row">
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="discapacidad" name="discapacidad"
                            class="form-control @error('discapacidad') is-invalid @enderror"
                            onchange="toggleDiscapacidad()">
                      <option value="1" {{ old('discapacidad',$empleado->discapacidad) === '1' ? 'selected' : '' }}>Sí</option>
                      <option value="0" {{ old('discapacidad',$empleado->discapacidad ?? '0') === '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('discapacidad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-8 mb-2 mb-md-0" id="desc_discapacidad_col">
                    <input id="desc_discapacidad" type="text" name="desc_discapacidad"
                          class="form-control @error('desc_discapacidad') is-invalid @enderror"
                          value="{{ old('desc_discapacidad',$empleado->desc_discapacidad) }}" placeholder="Detalle discapacidad">
                    @error('desc_discapacidad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>                 
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">¿Tiene tutor por discapacidad?</label>
              <div class="col-md-3">
                <select id="tutor_discapacidad" name="tutor_discapacidad"
                        class="form-control @error('tutor_discapacidad') is-invalid @enderror">
                  <option value="0" {{ old('tutor_discapacidad',$empleado->tutor_discapacidad ?? '0') === '0' ? 'selected' : '' }}>No</option>
                  <option value="1" {{ old('tutor_discapacidad',$empleado->tutor_discapacidad) === '1' ? 'selected' : '' }}>Sí</option>
                </select>
                @error('tutor_discapacidad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>

              <label class="col-md-3 col-form-label text-md-end">¿Jubilado?</label>
              <div class="col-md-3">
                <select id="jubilado" name="jubilado"
                        class="form-control @error('jubilado') is-invalid @enderror">
                  <option value="0" {{ old('jubilado',$empleado->jubilado ?? '0') === '0' ? 'selected' : '' }}>No</option>
                  <option value="1" {{ old('jubilado',$empleado->jubilado) === '1' ? 'selected' : '' }}>Sí</option>
                </select>
                @error('jubilado')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">¿Aporta a AFP?</label>

              <div class="col-md-9">
                <div class="row">

                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="aporta_afp" name="aporta_afp"
                            class="form-control @error('aporta_afp') is-invalid @enderror"
                            onchange="toggleAfp()">
                      <option value="1" {{ old('aporta_afp',$empleado->aporta_afp ?? '1') === '1' ? 'selected' : '' }}>Sí</option>
                      <option value="0" {{ old('aporta_afp',$empleado->aporta_afp) === '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('aporta_afp')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-4 mb-2 mb-md-0" id="afp_aporte_col"
                      style="display: {{ old('aporta_afp',$empleado->aporta_afp ?? '1')=='1' ? 'block':'none' }};">
                    <select id="afp_aporte" name="afp_aporte"
                            class="form-control @error('afp_aporte') is-invalid @enderror">
                      <option value="1" {{ old('afp_aporte',$empleado->afp_aporte ?? '1')=='1' ? 'selected':'' }}>AFP PREVISIÓN</option>
                      <option value="2" {{ old('afp_aporte',$empleado->afp_aporte)=='2' ? 'selected':'' }}>AFP FUTURO</option>
                    </select>
                    @error('afp_aporte')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                  <div class="col-md-4" id="nua_cua_col"
                      style="display: {{ old('aporta_afp',$empleado->aporta_afp ?? '1')=='1' ? 'block':'none' }}">
                    <input id="nua_cua" type="text" name="nua_cua"
                          class="form-control @error('nua_cua') is-invalid @enderror"
                          value="{{ old('nua_cua',$empleado->nua_cua) }}" placeholder="Ingrese NUA/CUA">
                    @error('nua_cua')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>

                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-3 col-form-label text-md-end">Caja de Salud</label>

              <div class="col-md-4">
                <select id="caja_salud" name="caja_salud"
                        class="form-control @error('caja_salud') is-invalid @enderror">
                  <option value="">-- Seleccione --</option>
                  @foreach([
                    '1'=>'1 - Caja Nacional de Salud (C.N.S.)',
                    '2'=>'2 - Caja Petrolera de Salud (C.P.S.)',
                    '3'=>'3 - Caja de Salud de Caminos',
                    '4'=>'4 - Caja Bancaria Estatal de Salud (C.B.E.S.)',
                    '5'=>'5 - Caja de Salud de la Banca Privada (C.S.B.P.)',
                    '6'=>'6 - Caja de Salud Cordes',
                    '7'=>'7 - Seguro Social Universitario (S.I.S.S.U.B.)',
                    '8'=>'8 - Corporación del Seguro Social Militar (COOSMIL)',
                    '9'=>'9 - Seguro Integral de Salud (SINEC)'
                  ] as $val=>$text)
                    <option value="{{ $val }}" {{ old('caja_salud',$empleado->caja_salud) == $val ? 'selected':'' }}>
                      {{ $text }}
                    </option>
                  @endforeach
                </select>
                @error('caja_salud')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            {{-- BOTÓN GUARDAR --}}
            <div class="row mt-4">
              <div class="col-md-12 text-right">
                <button type="submit" class="btn btn-success">
                  <i class="fa fa-save"></i> Guardar datos personales
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>

      {{-- ====== CONTRATOS APILADOS (ACORDEÓN) ====== --}}
      <div class="card shadow-sm">
        <div class="card-header">
          <h4 class="mb-0"><i class="fa fa-file-contract mr-1"></i> Contratos del empleado</h4>
        </div>

        <div class="card-body">
          @forelse($empleado->contratos as $index => $contrato)
            <div class="accordion mb-3" id="acordeon{{ $contrato->id }}">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button"
                          data-bs-toggle="collapse"
                          data-bs-target="#col{{ $contrato->id }}">
                    Contrato #{{ $index+1 }} — {{ $contrato->gproyecto->proyecto->nombre ?? 'Sin proyecto' }}
                  </button>
                </h2>
                <div id="col{{ $contrato->id }}" class="accordion-collapse collapse">
                  <div class="accordion-body">
                    @include('personal.contrato.partials.form_edit_contrato', [
                      'contrato' => $contrato,
                      'empleado' => $empleado
                    ])
                  </div>
                </div>
              </div>
            </div>
          @empty
            <p class="text-muted">Este empleado no tiene contratos registrados.</p>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</div>

{{-- MODAL: NUEVO CONTRATO PARA ESTE EMPLEADO --}}
{{-- Modal: Nuevo contrato --}}
<div class="modal fade" id="modalNuevoContrato" tabindex="-1" role="dialog" aria-labelledby="modalNuevoContratoLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalNuevoContratoLabel">
          Nuevo contrato para {{ $empleado->name }} {{ $empleado->firstname }} {{ $empleado->lastname }}
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form method="POST" action="{{ route('contratos.store') }}">
        @csrf

        {{-- id de usuario encriptado --}}
        <input type="hidden" name="user_token" value="{{ $tokenUser }}">

        <div class="modal-body">
          <div class="container-fluid">

            {{-- PROYECTO --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Proyecto</label>
              <div class="col-md-9">
                <select id="selectProyecto" name="gproyecto_id"
                        class="form-control select2 @error('gproyecto_id') is-invalid @enderror">
                    <option value="">-- Seleccione --</option>
                    @foreach($proyectos as $id => $nombre)
                        <option value="{{ $id }}"
                                data-inicio="{{ $proyectosFechas[$id]['inicio'] }}"
                                data-fin="{{ $proyectosFechas[$id]['fin'] }}"
                                {{ old('gproyecto_id') == $id ? 'selected' : '' }}>
                            {{ $nombre }}
                        </option>
                    @endforeach
                </select>
                @error('gproyecto_id')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- FECHAS --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Fecha ingreso</label>
              <div class="col-md-3">
                <input type="date" name="fecha_ingreso"
                       class="form-control @error('fecha_ingreso') is-invalid @enderror"
                       value="{{ old('fecha_ingreso') }}">
                @error('fecha_ingreso')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-3 col-form-label text-md-right">Fecha retiro</label>
              <div class="col-md-3">
                <input type="date" name="fecha_retiro"
                       class="form-control @error('fecha_retiro') is-invalid @enderror"
                       value="{{ old('fecha_retiro') }}">
                @error('fecha_retiro')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- MOTIVO RETIRO + SUCURSAL --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Motivo retiro</label>
              <div class="col-md-4">
                <select id="motivo_retiro" name="motivo_retiro"
                        class="form-control select2 @error('motivo_retiro') is-invalid @enderror">
                  <option value="0" {{ old('motivo_retiro','0') == '0' ? 'selected' : '' }}>
                    0 - Ninguno / No aplica
                  </option>
                  <option value="1" {{ old('motivo_retiro')=='1' ? 'selected' : '' }}>
                    1 - Retiro voluntario del trabajador
                  </option>
                  <option value="2" {{ old('motivo_retiro')=='2' ? 'selected' : '' }}>
                    2 - Vencimiento de contrato
                  </option>
                  <option value="3" {{ old('motivo_retiro')=='3' ? 'selected' : '' }}>
                    3 - Conclusión de obra
                  </option>
                  <option value="4" {{ old('motivo_retiro')=='4' ? 'selected' : '' }}>
                    4 - Perjuicio material intencional en instrumentos de trabajo
                  </option>
                  <option value="5" {{ old('motivo_retiro')=='5' ? 'selected' : '' }}>
                    5 - Revelación de secretos industriales
                  </option>
                  <option value="6" {{ old('motivo_retiro')=='6' ? 'selected' : '' }}>
                    6 - Omisiones/imprudencias que afecten seguridad o higiene
                  </option>
                  <option value="7" {{ old('motivo_retiro')=='7' ? 'selected' : '' }}>
                    7 - Inasistencia injustificada &gt; 6 días continuos
                  </option>
                  <option value="8" {{ old('motivo_retiro')=='8' ? 'selected' : '' }}>
                    8 - Incumplimiento total o parcial del convenio
                  </option>
                  <option value="9" {{ old('motivo_retiro')=='9' ? 'selected' : '' }}>
                    9 - Robo o hurto por el trabajador
                  </option>
                  <option value="10" {{ old('motivo_retiro')=='10' ? 'selected' : '' }}>
                    10 - Retiro forzoso
                  </option>
                </select>
                @error('motivo_retiro')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-2 col-form-label text-md-right">Sucursal</label>
              <div class="col-md-3">
                <select name="sucursal"
                        class="form-control @error('sucursal') is-invalid @enderror">
                  <option value="1" {{ old('sucursal','1')=='1' ? 'selected':'' }}>
                    Sucursal 1
                  </option>
                  <option value="2" {{ old('sucursal')=='2' ? 'selected':'' }}>
                    Sucursal 2
                  </option>
                </select>
                @error('sucursal')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- CLASIFICACIÓN LABORAL + CARGO --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Clasificación laboral</label>
              <div class="col-md-4">
                <select id="clasificacion_laboral" name="clasificacion_laboral"
                        class="form-control select2 @error('clasificacion_laboral') is-invalid @enderror">

                  <option value="1" {{ old('clasificacion_laboral','3')=='1' ? 'selected':'' }}>
                    1 - Ocupaciones de dirección en la administración pública y empresas
                  </option>
                  <option value="2" {{ old('clasificacion_laboral','3')=='2' ? 'selected':'' }}>
                    2 - Ocupaciones de profesionales científicos e intelectuales
                  </option>
                  <option value="3" {{ old('clasificacion_laboral','3')=='3' ? 'selected':'' }}>
                    3 - Ocupaciones de técnicos y profesionales de apoyo
                  </option>
                  <option value="4" {{ old('clasificacion_laboral','3')=='4' ? 'selected':'' }}>
                    4 - Empleados de oficina
                  </option>
                  <option value="5" {{ old('clasificacion_laboral','3')=='5' ? 'selected':'' }}>
                    5 - Trabajadores de los servicios y vendedores del comercio
                  </option>
                  <option value="6" {{ old('clasificacion_laboral','3')=='6' ? 'selected':'' }}>
                    6 - Productores y trabajadores en agricultura, pecuaria, agropecuaria y pesca
                  </option>
                  <option value="7" {{ old('clasificacion_laboral','3')=='7' ? 'selected':'' }}>
                    7 - Trabajadores industria extractiva, construcción, manufactura y oficios
                  </option>
                  <option value="8" {{ old('clasificacion_laboral','3')=='8' ? 'selected':'' }}>
                    8 - Operadores de instalaciones y maquinarias
                  </option>
                  <option value="9" {{ old('clasificacion_laboral','3')=='9' ? 'selected':'' }}>
                    9 - Trabajadores no calificados
                  </option>
                  <option value="10" {{ old('clasificacion_laboral','3')=='10' ? 'selected':'' }}>
                    10 - Fuerzas armadas
                  </option>
                </select>
                @error('clasificacion_laboral')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-2 col-form-label text-md-right">Cargo</label>
              <div class="col-md-3">
                <input type="text" name="cargo"
                       class="form-control @error('cargo') is-invalid @enderror"
                       value="{{ old('cargo') }}" placeholder="Cargo / Puesto">
                @error('cargo')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- MODALIDAD + TIPO CONTRATO --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Modalidad de contrato</label>
              <div class="col-md-4">
                <select name="modalidad_contrato"
                        class="form-control @error('modalidad_contrato') is-invalid @enderror">
                  <option value="1" {{ old('modalidad_contrato','4')=='1' ? 'selected' : '' }}>
                    1 - Tiempo indefinido
                  </option>
                  <option value="2" {{ old('modalidad_contrato','4')=='2' ? 'selected' : '' }}>
                    2 - A plazo fijo
                  </option>
                  <option value="3" {{ old('modalidad_contrato','4')=='3' ? 'selected' : '' }}>
                    3 - Por temporada
                  </option>
                  <option value="4" {{ old('modalidad_contrato','4')=='4' ? 'selected' : '' }}>
                    4 - Por realización de obra o servicio
                  </option>
                  <option value="5" {{ old('modalidad_contrato','4')=='5' ? 'selected' : '' }}>
                    5 - Condicional o eventual
                  </option>
                </select>
                @error('modalidad_contrato')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-2 col-form-label text-md-right">Tipo contrato</label>
              <div class="col-md-3">
                <select name="tipo_contrato"
                        class="form-control @error('tipo_contrato') is-invalid @enderror">
                  <option value="1" {{ old('tipo_contrato','1')=='1' ? 'selected':'' }}>
                    Indefinido
                  </option>
                  <option value="2" {{ old('tipo_contrato')=='2' ? 'selected':'' }}>
                    Plazo fijo
                  </option>
                </select>
                @error('tipo_contrato')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- DÍAS / HORAS PAGADAS --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Días pagados</label>
              <div class="col-md-3">
                <input type="number" name="dias_pagados"
                       class="form-control @error('dias_pagados') is-invalid @enderror"
                        min="0" value="30" placeholder="Ej. 30">
                @error('dias_pagados')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-3 col-form-label text-md-right">Horas pagadas</label>
              <div class="col-md-3">
                <select name="horas_pagados"
                        class="form-control @error('horas_pagados') is-invalid @enderror">
                  <option value="4" {{ old('horas_pagados','8')=='4' ? 'selected':'' }}>4 horas</option>
                  <option value="8" {{ old('horas_pagados','8')=='8' ? 'selected':'' }}>8 horas</option>
                </select>
                @error('horas_pagados')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- SUELDO BÁSICO + BONO --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Sueldo básico (Bs)</label>
              <div class="col-md-3">
                <input type="number" step="0.01" name="sueldo_basico"
                       class="form-control @error('sueldo_basico') is-invalid @enderror"
                       value="{{ old('sueldo_basico') }}" placeholder="0.00">
                @error('sueldo_basico')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-3 col-form-label text-md-right">Bono(s) (Bs)</label>
              <div class="col-md-3">
                <input type="number" step="0.01" name="bono"
                       class="form-control @error('bono') is-invalid @enderror"
                       value="{{ old('bono') }}" placeholder="0.00">
                @error('bono')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- TURNO + ESTADO --}}
            <div class="form-group row">
              <label class="col-md-3 col-form-label text-md-right">Turno</label>
              <div class="col-md-3">
                <select name="turno"
                        class="form-control @error('turno') is-invalid @enderror">
                  <option value="continuo" {{ old('turno','continuo')=='continuo' ? 'selected':'' }}>
                    Continuo
                  </option>
                  <option value="oficina" {{ old('turno')=='oficina' ? 'selected':'' }}>
                    Oficina
                  </option>
                </select>
                @error('turno')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>

              <label class="col-md-3 col-form-label text-md-right">Estado</label>
              <div class="col-md-3">
                <select name="estado"
                        class="form-control @error('estado') is-invalid @enderror">
                  <option value="activo" {{ old('estado','activo')=='activo' ? 'selected':'' }}>
                    Activo
                  </option>
                  <option value="finalizado" {{ old('estado')=='finalizado' ? 'selected':'' }}>
                    Finalizado
                  </option>
                </select>
                @error('estado')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-1"></i> Guardar contrato
          </button>
        </div>
      </form>

    </div>
  </div>
</div>
@endsection

@push('js')
<script>
    function toggleDescNac(select) {
        const esExtranjera = select.value === 'Ex';
        const col = document.getElementById('descrip_nac_col');
        const input = document.getElementById('descrip_nac');

        if (esExtranjera) {
            col.style.display = 'block';
            input.removeAttribute('disabled');
        } else {
            col.style.display = 'none';
            input.value = '';
            input.setAttribute('disabled', 'disabled');
        }
    }

    function toggleDiscapacidad() {
        const select = document.getElementById('discapacidad');
        const esDiscapacidad = select.value === '1';

        const colDesc = document.getElementById('desc_discapacidad_col');
        const inputDesc = document.getElementById('desc_discapacidad');

        if (esDiscapacidad) {
            colDesc.style.display = 'block';
            inputDesc.removeAttribute('disabled');
            inputDesc.readOnly = false;
        } else {
            colDesc.style.display = 'none';
            inputDesc.value = '';
            inputDesc.setAttribute('disabled', 'disabled');
        }
    }

    function toggleAfp() {
        const aporta = document.getElementById('aporta_afp').value;

        const afpCol = document.getElementById('afp_aporte_col');
        const afpInput = document.getElementById('afp_aporte');

        const nuaCol = document.getElementById('nua_cua_col');
        const nuaInput = document.getElementById('nua_cua');

        if (aporta === '1') {
            afpCol.style.display = 'block';
            nuaCol.style.display = 'block';
            afpInput.removeAttribute('disabled');
            nuaInput.removeAttribute('disabled');
        } else {
            afpCol.style.display = 'none';
            nuaCol.style.display = 'none';
            afpInput.setAttribute('disabled', 'disabled');
            nuaInput.setAttribute('disabled', 'disabled');
            afpInput.value = '1';
            nuaInput.value = '';
        }
    }

    function toggleTipoDoc() {
        const tipo = document.getElementById('tipo_doc').value;
        const expCol   = document.getElementById('exp_col');
        const expInput = document.getElementById('exp');

        if (tipo === 'ci') {
            expCol.style.display = 'block';
            expInput.removeAttribute('disabled');
        } else {
            expCol.style.display = 'none';
            expInput.setAttribute('disabled', 'disabled');
            expInput.value = '';
        }
    }

    function calcEdad(input) {
        const fecha = input.value;
        const edadInput = document.getElementById('edad');

        if (!fecha) {
            edadInput.value = '';
            return;
        }

        const hoy = new Date();
        const nacimiento = new Date(fecha);

        let edad = hoy.getFullYear() - nacimiento.getFullYear();
        const mes = hoy.getMonth() - nacimiento.getMonth();

        if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
            edad--;
        }

        edadInput.value = edad >= 0 ? edad : '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleDescNac(document.getElementById('nacionalidad'));
        toggleDiscapacidad();
        toggleAfp();
        toggleTipoDoc();
    });

 $(document).ready(function() {
    $('.select2').select2({
        width: '100%',
        dropdownParent: $('#modalNuevoContrato') // ← IMPORTANTE
    });
});


document.addEventListener('DOMContentLoaded', function () {

    const selectProy = document.getElementById('selectProyecto');
    const form = document.querySelector('#modalNuevoContrato form');

    form.addEventListener('submit', function (e) {

        const option = selectProy.options[selectProy.selectedIndex];

        // Si no seleccionó proyecto no validamos
        if (!option || !option.dataset.inicio) return;

        const inicioProy = new Date(option.dataset.inicio);
        const finProy    = new Date(option.dataset.fin);

        const ing = new Date(document.querySelector('[name="fecha_ingreso"]').value);
        const ret = new Date(document.querySelector('[name="fecha_retiro"]').value);

        // VALIDACIONES
        if (ing < inicioProy || ing > finProy) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Fecha de ingreso fuera del rango',
                text: `La fecha de ingreso debe estar entre 
                       ${option.dataset.inicio} y ${option.dataset.fin}`,
            });
            return;
        }

        if (ret < inicioProy || ret > finProy) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Fecha de retiro fuera del rango',
                text: `La fecha de retiro debe estar entre 
                       ${option.dataset.inicio} y ${option.dataset.fin}`,
            });
            return;
        }
    });

});
</script>
@endpush