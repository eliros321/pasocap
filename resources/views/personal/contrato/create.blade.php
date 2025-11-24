@extends('layouts.app')
@section('plugins.Select2', true)
@section('plugins.Select2Bootstrap4', true)


@section('content')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="card shadow-sm">
          <div class="card-header">{{ __('Datos Personales') }}</div>

          <div class="card-body">
            <!--{{Form::open(['url' => 'contratos/store',  'method' => 'post', 'role' => 'form'])}} -->
            <form method="POST" action="{{ route('empleados.store') }}">
              @csrf

              <div class="row mb-3">
                <label class="col-md-4 col-form-label text-md-end">Nombres y Apellidos</label>
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-4 mb-2 mb-md-0">
                      <input id="name" type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nombres">
                      @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                      @enderror
                    </div>

                    <div class="col-md-4 mb-2 mb-md-0">
                      <input id="firstname" type="text"
                            class="form-control @error('firstname') is-invalid @enderror"
                            name="firstname" value="{{ old('firstname') }}" required autocomplete="firstname" placeholder="Apellido paterno">
                      @error('firstname')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                      @enderror
                    </div>

                    <div class="col-md-4">
                      <input id="lastname" type="text"
                            class="form-control @error('lastname') is-invalid @enderror"
                            name="lastname" value="{{ old('lastname') }}" required autocomplete="lastname" placeholder="Apellido materno">
                      @error('lastname')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>

              {{-- Email --}}
              <div class="row mb-3">
                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Correo electrónico') }}</label>
                <div class="col-md-6">
                  <input id="email" type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email">
                  @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>

              {{-- Contraseña --}}
              <div class="row mb-3">
                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Contraseña') }}</label>

                <div class="col-md-6">
                  <div class="input-group">
                    <input id="password"
                          type="password"
                          class="form-control @error('password') is-invalid @enderror"
                          name="password"
                          required autocomplete="new-password"
                          placeholder="********">

                    <div class="input-group-append">
                      <button type="button" class="btn btn-outline-secondary"
                              onclick="togglePassword('password', this)">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                  </div>

                  @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>

              {{-- Confirmar contraseña --}}
              <div class="row mb-3">
                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirmar Contraseña') }}</label>

                <div class="col-md-6">
                  <div class="input-group">
                    <input id="password-confirm"
                          type="password"
                          class="form-control"
                          name="password_confirmation"
                          required autocomplete="new-password"
                          placeholder="********">

                    <div class="input-group-append">
                      <button type="button" class="btn btn-outline-secondary"
                              onclick="togglePassword('password-confirm', this)">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>


            <div class="row mb-3">
              <label for="tipo" class="col-md-4 col-form-label text-md-end">Tipo</label>
              <div class="col-md-6">
                <select id="tipo" name="tipo" class="form-control">
                  <option value="tecnico" {{ old('tipo')=='tecnico'?'selected':'' }}>Técnico</option>
                  <option value="coordinador" {{ old('tipo')=='coordinador'?'selected':'' }}>Coordinador</option>
                  <option value="gestion" {{ old('tipo')=='gestion'?'selected':'' }}>Gestión</option>
                  <option value="contabilidad" {{ old('tipo')=='contabilidad'?'selected':'' }}>Contabilidad</option>
                  <option value="admin" {{ old('tipo')=='admin'?'selected':'' }}>Admin</option>
                  <option value="superadmin" {{ old('tipo')=='superadmin'?'selected':'' }}>Superadmin</option>
                </select>
                @error('tipo')<span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            {{-- Tipo de documento + Número + Expedido --}}
            <div class="row mb-3"> 
              <label class="col-md-4 col-form-label text-md-end">Documento / Expedido</label>

              <div class="col-md-8">
                <div class="row">

                  {{-- Tipo de documento --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="tipo_doc" name="tipo_doc"
                            class="form-control @error('tipo_doc') is-invalid @enderror"
                            onchange="toggleTipoDoc()">
                      <option value="ci" {{ old('tipo_doc','ci') == 'ci' ? 'selected' : '' }}>CI</option>
                      <option value="ci_extranjero" {{ old('tipo_doc') == 'ci_extranjero' ? 'selected' : '' }}>
                        CI extranjero
                      </option>
                      <option value="pasaporte" {{ old('tipo_doc') == 'pasaporte' ? 'selected' : '' }}>
                        Pasaporte
                      </option>
                    </select>
                    @error('tipo_doc')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- Número de documento (usa el campo ci en BD) --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <input id="ci" type="text" name="ci"
                          class="form-control @error('ci') is-invalid @enderror"
                          value="{{ old('ci') }}" required>
                    @error('ci')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- Expedido (solo para CI nacional) --}}
                  <div class="col-md-4" id="exp_col"
                      style="display: {{ old('tipo_doc','ci') == 'ci' ? 'block' : 'none' }};">
                    <select id="exp" name="exp"
                            class="form-control @error('exp') is-invalid @enderror" {{ old('tipo_doc','ci') == 'ci' ? '' : 'disabled' }} >
                      @foreach (['PT'=>'Potosí','LP'=>'La Paz','OR'=>'Oruro','CH'=>'Chuquisaca','CBBA'=>'Cochabamba','PD'=>'Pando','TJA'=>'Tarija','BE'=>'Beni','SCZ'=>'Santa Cruz'] as $val=>$text)
                        <option value="{{ $val }}" {{ old('exp')==$val?'selected':'' }}>{{ $text }}</option>
                      @endforeach
                    </select>
                    @error('exp')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Dirección / Teléfono</label>

              <div class="col-md-8">
                <div class="row">
                  {{-- Dirección --}}
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input id="cua" type="text" name="direccion"
                          class="form-control @error('direccion') is-invalid @enderror"
                          value="{{ old('direccion') }}" placeholder="Dirección">
                    @error('direccion')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- Teléfono --}}
                  <div class="col-md-6">
                    <input id="telefono" type="text" name="telefono"
                          class="form-control @error('telefono') is-invalid @enderror"
                          value="{{ old('telefono') }}" required placeholder="Teléfono/Celular">
                    @error('telefono')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Género</label>

              <div class="col-md-6 d-flex align-items-center">
                <div class="form-check mr-4"> <!-- me-4 si usas BS5 -->
                  <input class="form-check-input" type="radio" name="genero" id="genF" value="F"
                        {{ old('genero')=='F'?'checked':'' }}>
                  <label class="form-check-label" for="genF">Femenino</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="genero" id="genM" value="M"
                        {{ old('genero','M')=='M'?'checked':'' }}>
                  <label class="form-check-label" for="genM">Masculino</label>
                </div>
              </div>
            </div>

            {{-- Nacionalidad + Descripción en una sola fila --}}
            <div class="row mb-3">
              <label for="nacionalidad" class="col-md-4 col-form-label text-md-end">Nacionalidad</label>

              <div class="col-md-8">
                <div class="row">

                  {{-- Nacionalidad --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="nacionalidad" name="nacionalidad"
                            class="form-control @error('nacionalidad') is-invalid @enderror"
                            onchange="toggleDescNac(this)">
                      <option value="Bolivia" {{ old('nacionalidad','Bolivia')=='Bolivia'?'selected':'' }}>
                        Boliviana
                      </option>
                      <option value="Ex" {{ old('nacionalidad')=='Ex'?'selected':'' }}>
                        Extranjera
                      </option>
                    </select>
                    @error('nacionalidad')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- Descripción nacionalidad SOLO SI ES EXTRANJERA --}}
                  <div class="col-md-8" id="descrip_nac_col"
                      style="display: {{ old('nacionalidad')=='Ex'?'block':'none' }};">
                    <input id="descrip_nac" type="text" name="descrip_nac"
                          class="form-control @error('descrip_nac') is-invalid @enderror"
                          value="{{ old('descrip_nac') }}" placeholder="País / Nro. doc. / detalle">
                    @error('descrip_nac')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                </div>
              </div>
            </div>

            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Fecha de nacimiento / Edad</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                          class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                          value="{{ old('fecha_nacimiento') }}" oninput="calcEdad(this)">
                    @error('fecha_nacimiento')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <input id="edad" type="number" name="edad"
                          class="form-control @error('edad') is-invalid @enderror"
                          value="{{ old('edad') }}" readonly>
                    @error('edad')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>
                </div>
              </div>
            </div>


            <div class="row mb-3">
              <label for="discapacidad" class="col-md-4 col-form-label text-md-end">¿Discapacidad?</label>

              <div class="col-md-8">
                <div class="row">
                  {{-- Select discapacidad --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="discapacidad" name="discapacidad"
                            class="form-control @error('discapacidad') is-invalid @enderror"
                            onchange="toggleDiscapacidad()">
                      {{-- Por defecto 0 (No) --}}
                      <option value="1" {{ old('discapacidad','0') === '1' ? 'selected' : '' }}>Sí</option>
                      <option value="0" {{ old('discapacidad','0') === '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('discapacidad')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- Descripción discapacidad --}}
                  <div class="col-md-8 mb-2 mb-md-0" id="desc_discapacidad_col">
                    <input id="desc_discapacidad" type="text" name="desc_discapacidad"
                          class="form-control @error('desc_discapacidad') is-invalid @enderror"
                          value="{{ old('desc_discapacidad') }}" placeholder="Detalle discapacidad">
                    @error('desc_discapacidad')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>                 
                </div>
              </div>
            </div>
            {{-- ¿Tiene tutor por discapacidad? --}}
            <div class="row mb-3">
              <label for="tutor_discapacidad" class="col-md-4 col-form-label text-md-end">
                ¿Tiene tutor por discapacidad?
              </label>

              <div class="col-md-6">
                <select id="tutor_discapacidad" name="tutor_discapacidad"
                        class="form-control @error('tutor_discapacidad') is-invalid @enderror">
                  <option value="0" {{ old('tutor_discapacidad','0') === '0' ? 'selected' : '' }}>No</option>
                  <option value="1" {{ old('tutor_discapacidad') === '1' ? 'selected' : '' }}>Sí</option>
                </select>
                @error('tutor_discapacidad')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- Jubilado --}}
            <div class="row mb-3">
              <label for="jubilado" class="col-md-4 col-form-label text-md-end">¿Jubilado?</label>

              <div class="col-md-6">
                <select id="jubilado" name="jubilado"
                        class="form-control @error('jubilado') is-invalid @enderror">
                  <option value="0" {{ old('jubilado','0') === '0' ? 'selected' : '' }}>
                    No
                  </option>
                  <option value="1" {{ old('jubilado') === '1' ? 'selected' : '' }}>
                    Sí
                  </option>
                </select>

                @error('jubilado')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- Aporta AFP + AFP Aporte + NUA/CUA --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">¿Aporta a AFP?</label>

              <div class="col-md-8">
                <div class="row">

                  {{-- Aporta AFP (default 1) --}}
                  <div class="col-md-4 mb-2 mb-md-0">
                    <select id="aporta_afp" name="aporta_afp"
                            class="form-control @error('aporta_afp') is-invalid @enderror"
                            onchange="toggleAfp()">
                      <option value="1" {{ old('aporta_afp','1') === '1' ? 'selected' : '' }}>Sí</option>
                      <option value="0" {{ old('aporta_afp') === '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('aporta_afp')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- AFP: Previsión / Futuro --}}
                  <div class="col-md-4 mb-2 mb-md-0" id="afp_aporte_col"
                      style="display: {{ old('aporta_afp','1')=='1' ? 'block':'none' }};">
                    <select id="afp_aporte" name="afp_aporte"
                            class="form-control @error('afp_aporte') is-invalid @enderror">
                      <option value="1" {{ old('afp_aporte','1')=='1' ? 'selected':'' }}>
                        AFP PREVISIÓN
                      </option>
                      <option value="2" {{ old('afp_aporte')=='2' ? 'selected':'' }}>
                        AFP FUTURO
                      </option>
                    </select>
                    @error('afp_aporte')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                  {{-- NUA/CUA --}}
                  <div class="col-md-4" id="nua_cua_col"
                      style="display: {{ old('aporta_afp','1')=='1' ? 'block':'none' }}">
                    <input id="nua_cua" type="text" name="nua_cua"
                          class="form-control @error('nua_cua') is-invalid @enderror"
                          value="{{ old('nua_cua') }}" placeholder="Ingrese NUA/CUA">
                    @error('nua_cua')
                      <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                  </div>

                </div>
              </div>
            </div>

            {{-- Caja de Salud --}}
            <div class="row mb-3">
              <label for="caja_salud" class="col-md-4 col-form-label text-md-end">Caja de Salud</label>

              <div class="col-md-6">
                <select id="caja_salud" name="caja_salud"
                        class="form-control @error('caja_salud') is-invalid @enderror">

                  <option value="">-- Seleccione --</option>

                  <option value="1" {{ old('caja_salud','7') === '1' ? 'selected' : '' }}>
                    1 - Caja Nacional de Salud (C.N.S.)
                  </option>

                  <option value="2" {{ old('caja_salud','7') === '2' ? 'selected' : '' }}>
                    2 - Caja Petrolera de Salud (C.P.S.)
                  </option>

                  <option value="3" {{ old('caja_salud','7') === '3' ? 'selected' : '' }}>
                    3 - Caja de Salud de Caminos
                  </option>

                  <option value="4" {{ old('caja_salud','7') === '4' ? 'selected' : '' }}>
                    4 - Caja Bancaria Estatal de Salud (C.B.E.S.)
                  </option>

                  <option value="5" {{ old('caja_salud','7') === '5' ? 'selected' : '' }}>
                    5 - Caja de Salud de la Banca Privada (C.S.B.P.)
                  </option>

                  <option value="6" {{ old('caja_salud','7') === '6' ? 'selected' : '' }}>
                    6 - Caja de Salud Cordes
                  </option>

                  <option value="7" {{ old('caja_salud','7') === '7' ? 'selected' : '' }}>
                    7 - Seguro Social Universitario (S.I.S.S.U.B.)
                  </option>

                  <option value="8" {{ old('caja_salud','7') === '8' ? 'selected' : '' }}>
                    8 - Corporación del Seguro Social Militar (COOSMIL)
                  </option>

                  <option value="9" {{ old('caja_salud','7') === '9' ? 'selected' : '' }}>
                    9 - Seguro Integral de Salud (SINEC)
                  </option>

                </select>

                @error('caja_salud')
                  <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- Botón --}}
            <div class="row mb-0">
              <div class="col-md-6 offset-md-4">
                <button type="submit" class="btn btn-primary">
                  {{ __('Registrar') }}
                </button>
              </div>
            </div>
          </form>
            <!--{{ Form::close() }}-->
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection




@push('js')
<script>
/**
 * Alterna mostrar/ocultar la contraseña tomando el input del mismo .input-group
 * (así no dependes de IDs y funciona para ambos campos).
 */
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

    // Mantener estado después de errores
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('nacionalidad');
        toggleDescNac(select);
    });


//////mostrar/ocultar detalle discapacidad//////

function toggleDiscapacidad() {
    const select = document.getElementById('discapacidad');
    const esDiscapacidad = select.value === '1';

    const colDesc = document.getElementById('desc_discapacidad_col');
    const inputDesc = document.getElementById('desc_discapacidad');

    if (esDiscapacidad) {
        // Mostrar y habilitar
        colDesc.style.display = 'block';
        inputDesc.removeAttribute('disabled');
        inputDesc.readOnly = false;
    } else {
        // Ocultar y deshabilitar
        colDesc.style.display = 'none';
        inputDesc.value = '';
        inputDesc.setAttribute('disabled', 'disabled');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleDiscapacidad();
});
  ////////////////////HABILITAR / DESHABILITAR AFP///////////

function toggleAfp() {
    const aporta = document.getElementById('aporta_afp').value;

    const afpCol = document.getElementById('afp_aporte_col');
    const afpInput = document.getElementById('afp_aporte');

    const nuaCol = document.getElementById('nua_cua_col');
    const nuaInput = document.getElementById('nua_cua');

    if (aporta === '1') {
        // Mostrar y habilitar
        afpCol.style.display = 'block';
        nuaCol.style.display = 'block';

        afpInput.removeAttribute('disabled');
        nuaInput.removeAttribute('disabled');
    } else {
        // Ocultar y deshabilitar
        afpCol.style.display = 'none';
        nuaCol.style.display = 'none';

        afpInput.setAttribute('disabled', 'disabled');
        nuaInput.setAttribute('disabled', 'disabled');

        afpInput.value = '1';
        nuaInput.value = '';
    }
}

// Mantiene el estado después de errores
document.addEventListener('DOMContentLoaded', function() {
    toggleAfp();
});

  // Mantener estado después de errores
  document.addEventListener('DOMContentLoaded', function () {
      toggleAfp();
  });


  //////////// MOSTRAR/OCULTAR ////////////////// 

  function toggleTipoDoc() {
    const tipo = document.getElementById('tipo_doc').value;
    const expCol   = document.getElementById('exp_col');
    const expInput = document.getElementById('exp');

    if (tipo === 'ci') {
        // Mostrar y habilitar EXPEDIDO
        expCol.style.display = 'block';
        expInput.removeAttribute('disabled');
    } else {
        // Ocultar y deshabilitar EXPEDIDO
        expCol.style.display = 'none';
        expInput.setAttribute('disabled', 'disabled');
        expInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleTipoDoc();
});

///////////////CALCULAR LA EDAD////////////////////////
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

    // Ajuste por mes/día si aún no cumplió en el año actual
    if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
        edad--;
    }

    edadInput.value = edad >= 0 ? edad : '';
}
</script>
@endpush