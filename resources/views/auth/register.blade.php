@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-header">{{ __('Registro') }}</div>

        <div class="card-body">
          <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nombre --}}
            <div class="row mb-3">
              <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Nombre') }}</label>
              <div class="col-md-6">
                <input id="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus required>
                @error('name')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

             <div class="row mb-3">
              <label for="firstname" class="col-md-4 col-form-label text-md-end">{{ __('Apellido Paterno') }}</label>
              <div class="col-md-6">
                <input id="firstname" type="text"
                       class="form-control @error('firstname') is-invalid @enderror"
                       name="firstname" value="{{ old('firstname') }}" required autocomplete="name" autofocus>
                @error('firstname')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            {{-- apellido materno --}}
            <div class="row mb-3">
              <label for="lastname" class="col-md-4 col-form-label text-md-end">{{ __('Apellido materno') }}</label>
              <div class="col-md-6">
                <input id="lastname" type="text"
                       class="form-control @error('lastname') is-invalid @enderror"
                       name="lastname" value="{{ old('lastname') }}" required autocomplete="lastname" autofocus>
                @error('lastname')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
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

          <div class="row mb-3">
            <label for="ci" class="col-md-4 col-form-label text-md-end">CI</label>
            <div class="col-md-6">
              <input id="ci" type="text" name="ci" class="form-control @error('ci') is-invalid @enderror"
                    value="{{ old('ci') }}" required>
              @error('ci')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label for="exp" class="col-md-4 col-form-label text-md-end">Expedido</label>
            <div class="col-md-6">
              <select id="exp" name="exp" class="form-control @error('exp') is-invalid @enderror" required>
                @foreach (['PT'=>'Potosí','LP'=>'La Paz','OR'=>'Oruro','CH'=>'Chuquisaca','CBBA'=>'Cochabamba','PD'=>'Pando','TJA'=>'Tarija','BE'=>'Beni','SCZ'=>'Santa Cruz'] as $val=>$text)
                  <option value="{{ $val }}" {{ old('exp')==$val?'selected':'' }}>{{ $text }}</option>
                @endforeach
              </select>
              @error('exp')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label for="cua" class="col-md-4 col-form-label text-md-end">CUA</label>
            <div class="col-md-6">
              <input id="cua" type="text" name="cua" class="form-control @error('cua') is-invalid @enderror"
                    value="{{ old('cua') }}">
              @error('cua')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label for="telefono" class="col-md-4 col-form-label text-md-end">Teléfono/Celular</label>
            <div class="col-md-6">
              <input id="telefono" type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
                    value="{{ old('telefono') }}" required>
              @error('telefono')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-md-4 col-form-label text-md-end">Género</label>

            <div class="col-md-6 d-flex align-items-center">
              <div class="form-check mr-4"> <!-- me-4 si usas BS5 -->
                <input class="form-check-input" type="radio" name="genero" id="genF" value="Femenino"
                      {{ old('genero')=='Femenino'?'checked':'' }}>
                <label class="form-check-label" for="genF">Femenino</label>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="radio" name="genero" id="genM" value="Masculino"
                      {{ old('genero','Masculino')=='Masculino'?'checked':'' }}>
                <label class="form-check-label" for="genM">Masculino</label>
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <label for="nacionalidad" class="col-md-4 col-form-label text-md-end">Nacionalidad</label>
            <div class="col-md-6">
              <select id="nacionalidad" name="nacionalidad" class="form-control @error('nacionalidad') is-invalid @enderror"
                      onchange="toggleDescNac(this)">
                <option value="boliviana" {{ old('nacionalidad','boliviana')=='boliviana'?'selected':'' }}>Boliviana</option>
                <option value="Ex" {{ old('nacionalidad')=='Ex'?'selected':'' }}>Extranjera</option>
              </select>
              @error('nacionalidad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div id="descrip_nac_wrapper" class="row mb-3" style="display: {{ old('nacionalidad')=='Ex'?'flex':'none' }};">
            <label for="descrip_nac" class="col-md-4 col-form-label text-md-end">Descripción nacionalidad</label>
            <div class="col-md-6">
              <input id="descrip_nac" type="text" name="descrip_nac"
                    class="form-control @error('descrip_nac') is-invalid @enderror"
                    value="{{ old('descrip_nac') }}" placeholder="País / Nro. doc. / detalle">
              @error('descrip_nac')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label for="fecha_nacimiento" class="col-md-4 col-form-label text-md-end">Fecha de nacimiento</label>
            <div class="col-md-6">
              <input id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                    class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                    value="{{ old('fecha_nacimiento') }}" oninput="calcEdad(this)">
              @error('fecha_nacimiento')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div>

          <div class="row mb-3">
            <label for="edad" class="col-md-4 col-form-label text-md-end">Edad</label>
            <div class="col-md-6">
              <input id="edad" type="number" name="edad"
                    class="form-control @error('edad') is-invalid @enderror"
                    value="{{ old('edad') }}" readonly>
              @error('edad')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
            </div>
          </div> 

          {{-- Botón --}}
          <div class="row mb-0">
            <div class="col-md-6 offset-md-4">
              <button type="submit" class="btn btn-primary">
                {{ __('Registrarse') }}
              </button>
            </div>
          </div>

          </form>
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
    function togglePassword(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon  = btn.querySelector('i');
      const isPass = input.type === 'password';
      input.type = isPass ? 'text' : 'password';
      icon.classList.toggle('fa-eye', !isPass);
      icon.classList.toggle('fa-eye-slash', isPass);
    }

function calcEdad(el) {
  const val = el.value;
  const out = document.getElementById('edad');
  if (!val) { out.value = ''; return; }
  const birth = new Date(val + 'T00:00:00');
  const today = new Date();
  let age = today.getFullYear() - birth.getFullYear();
  const m = today.getMonth() - birth.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
  out.value = age >= 0 ? age : '';
}

function toggleDescNac(sel){
  const wrap = document.getElementById('descrip_nac_wrapper');
  wrap.style.display = (sel.value === 'Ex') ? 'flex' : 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  const f = document.getElementById('fecha_nacimiento');
  if (f && f.value) calcEdad(f);
});
</script>
@endpush