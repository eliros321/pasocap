@extends('layouts.app')
@section('plugins.Select2', true)
@section('plugins.Select2Bootstrap4', true)


@section('content')
  <div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow-sm">
        <div class="card-header">
          Nuevo Contrato - {{ $empleado->name }} {{ $empleado->firstname }} {{ $empleado->lastname }}
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('contratos.store') }}">
            @csrf

            <input type="hidden" name="user_id" value="{{ $empleado->id }}">

            {{-- Proyecto --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Proyecto</label>
              <div class="col-md-8">
                <select name="gproyecto_id" class="form-control">
                    <option value="">-- Seleccione --</option>
                    @foreach($proyectos as $row)
                        <option value="{{ $row->id }}">{{ strtoupper($row->proyecto->nombre)}} | {{ strtoupper($row->fecha_inicio)}} - {{ strtoupper($row->fecha_fin)}} </option>
                    @endforeach
                </select>
                @error('gproyecto_id')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            {{-- Fecha ingreso / retiro --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Fechas</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input type="date" name="fecha_ingreso"
                           class="form-control @error('fecha_ingreso') is-invalid @enderror"
                           value="{{ old('fecha_ingreso') }}" required>
                    @error('fecha_ingreso')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                  <div class="col-md-6">
                    <input type="date" name="fecha_retiro"
                           class="form-control @error('fecha_retiro') is-invalid @enderror"
                           value="{{ old('fecha_retiro') }}">
                    @error('fecha_retiro')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Motivo retiro --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Motivo retiro</label>
              <div class="col-md-6">
                <select id="motivo_retiro" name="motivo_retiro"
                      class="form-control select2 @error('motivo_retiro') is-invalid @enderror">

                  <option value="0" {{ old('motivo_retiro', '0') == '0' ? 'selected' : '' }}>
                      0 - Ninguno / No aplica
                  </option>

                  <option value="1" {{ old('motivo_retiro')=='1' ? 'selected':'' }}>
                      1 - Retiro voluntario del trabajador
                  </option>

                  <option value="2" {{ old('motivo_retiro')=='2' ? 'selected':'' }}>
                      2 - Vencimiento de contrato
                  </option>

                  <option value="3" {{ old('motivo_retiro')=='3' ? 'selected':'' }}>
                      3 - Conclusión de obra
                  </option>

                  <option value="4" {{ old('motivo_retiro')=='4' ? 'selected':'' }}>
                      4 - Perjuicio material intencional en instrumentos de trabajo
                  </option>

                  <option value="5" {{ old('motivo_retiro')=='5' ? 'selected':'' }}>
                      5 - Revelación de secretos industriales
                  </option>

                  <option value="6" {{ old('motivo_retiro')=='6' ? 'selected':'' }}>
                      6 - Omisiones o imprudencias que afecten seguridad o higiene industrial
                  </option>

                  <option value="7" {{ old('motivo_retiro')=='7' ? 'selected':'' }}>
                      7 - Inasistencia injustificada de más de seis días continuos
                  </option>

                  <option value="8" {{ old('motivo_retiro')=='8' ? 'selected':'' }}>
                      8 - Incumplimiento total o parcial del convenio
                  </option>

                  <option value="9" {{ old('motivo_retiro')=='9' ? 'selected':'' }}>
                      9 - Robo o hurto cometido por el trabajador
                  </option>

                  <option value="10" {{ old('motivo_retiro')=='10' ? 'selected':'' }}>
                      10 - Retiro forzoso
                  </option>

              </select>

              @error('motivo_retiro')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
              </div>
            </div>

            {{-- Sucursal / Clasificación laboral --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Sucursal / Clasificación laboral</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <select name="sucursal" class="form-control @error('sucursal') is-invalid @enderror">
                      <option value="1" {{ old('sucursal','1')=='1'?'selected':'' }}>Sucursal 1</option>
                      <option value="2" {{ old('sucursal')=='2'?'selected':'' }}>Sucursal 2</option>
                    </select>
                    @error('sucursal')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                  <div class="col-md-6">
                      <select id="clasificacion_laboral" name="clasificacion_laboral"
                              class="form-control select2 @error('clasificacion_laboral') is-invalid @enderror">
                          <option value="">-- Seleccione una clasificación --</option>

                          <option value="1" {{ old('clasificacion_laboral', '3')=='1' ? 'selected':'' }}>
                              1 - Ocupaciones de dirección en la administración pública y empresas
                          </option>

                          <option value="2" {{ old('clasificacion_laboral', '3')=='2' ? 'selected':'' }}>
                              2 - Ocupaciones de profesionales científicos e intelectuales
                          </option>

                          <option value="3" {{ old('clasificacion_laboral', '3')=='3' ? 'selected':'' }}>
                              3 - Ocupaciones de técnicos y profesionales de apoyo
                          </option>

                          <option value="4" {{ old('clasificacion_laboral', '3')=='4' ? 'selected':'' }}>
                              4 - Empleados de oficina
                          </option>

                          <option value="5" {{ old('clasificacion_laboral', '3')=='5' ? 'selected':'' }}>
                              5 - Trabajadores de los servicios y vendedores del comercio
                          </option>

                          <option value="6" {{ old('clasificacion_laboral', '3')=='6' ? 'selected':'' }}>
                              6 - Productores y trabajadores en agricultura, pecuaria, agropecuaria y pesca
                          </option>

                          <option value="7" {{ old('clasificacion_laboral', '3')=='7' ? 'selected':'' }}>
                              7 - Trabajadores industria extractiva, construcción, manufactura y oficios
                          </option>

                          <option value="8" {{ old('clasificacion_laboral', '3')=='8' ? 'selected':'' }}>
                              8 - Operadores de instalaciones y maquinarias
                          </option>

                          <option value="9" {{ old('clasificacion_laboral', '3')=='9' ? 'selected':'' }}>
                              9 - Trabajadores no calificados
                          </option>

                          <option value="10" {{ old('clasificacion_laboral', '3')=='10' ? 'selected':'' }}>
                              10 - Fuerzas armadas
                          </option>
                      </select>

                      @error('clasificacion_laboral')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                      @enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Cargo --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Cargo</label>
              <div class="col-md-6">
                <input type="text" name="cargo" class="form-control @error('cargo') is-invalid @enderror"
                       value="{{ old('cargo') }}">
                @error('cargo')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
              </div>
            </div>

            {{-- Modalidad / Tipo contrato --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Modalidad / Tipo contrato</label>
               <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <select name="modalidad_contrato"
                          class="form-control @error('modalidad_contrato') is-invalid @enderror">

                      <option value="1" {{ old('modalidad_contrato', '4') == '1' ? 'selected' : '' }}>
                          1 - Tiempo indefinido
                      </option>

                      <option value="2" {{ old('modalidad_contrato', '4') == '2' ? 'selected' : '' }}>
                          2 - A plazo fijo
                      </option>

                      <option value="3" {{ old('modalidad_contrato', '4') == '3' ? 'selected' : '' }}>
                          3 - Por temporada
                      </option>

                      <option value="4" {{ old('modalidad_contrato', '4') == '4' ? 'selected' : '' }}>
                          4 - Por realización de obra o servicio
                      </option>

                      <option value="5" {{ old('modalidad_contrato', '4') == '5' ? 'selected' : '' }}>
                          5 - Condicional o eventual
                      </option>

                  </select>

                  @error('modalidad_contrato')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                  @enderror              
                  </div>
                  <div class="col-md-6">
                    <select name="tipo_contrato"
                            class="form-control @error('tipo_contrato') is-invalid @enderror">
                      <option value="1" {{ old('tipo_contrato','1')=='1'?'selected':'' }}>Indefinido</option>
                      <option value="2" {{ old('tipo_contrato')=='2'?'selected':'' }}>Plazo fijo</option>
                    </select>
                    @error('tipo_contrato')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Días / Horas pagados --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Días / Horas pagadas</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input type="number" name="dias_pagados"
                           class="form-control @error('dias_pagados') is-invalid @enderror"
                           value="30" min="0">
                    @error('dias_pagados')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                  <div class="col-md-6">
                    <select name="horas_pagados"
                            class="form-control @error('horas_pagados') is-invalid @enderror">
                      <option value="4" {{ old('horas_pagados')=='4'?'selected':'' }}>4 horas</option>
                      <option value="8" {{ old('horas_pagados','8')=='8'?'selected':'' }}>8 horas</option>
                    </select>
                    @error('horas_pagados')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Sueldo básico / Bono --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Sueldo básico / Bono</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <input type="number" step="0.01" name="sueldo_basico"
                           class="form-control @error('sueldo_basico') is-invalid @enderror"
                           value="{{ old('sueldo_basico') }}" required>
                    @error('sueldo_basico')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                  <div class="col-md-6">
                    <input type="number" step="0.01" name="bono"
                           class="form-control @error('bono') is-invalid @enderror"
                           value="{{ old('bono') }}">
                    @error('bono')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Turno / Estado --}}
            <div class="row mb-3">
              <label class="col-md-4 col-form-label text-md-end">Turno / Estado</label>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <select name="turno" class="form-control @error('turno') is-invalid @enderror">
                      <option value="continuo" {{ old('turno')=='continuo'?'selected':'' }}>Continuo</option>
                      <option value="oficina" {{ old('turno','oficina')=='oficina'?'selected':'' }}>Oficina</option>
                    </select>
                    @error('turno')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                  <div class="col-md-6">
                    <select name="estado" class="form-control @error('estado') is-invalid @enderror">
                      <option value="activo" {{ old('estado','activo')=='activo'?'selected':'' }}>Activo</option>
                      <option value="finalizado" {{ old('estado')=='finalizado'?'selected':'' }}>Finalizado</option>
                    </select>
                    @error('estado')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                  </div>
                </div>
              </div>
            </div>

            {{-- Botón --}}
            <div class="row mb-0">
              <div class="col-md-6 offset-md-4">
                <button type="submit" class="btn btn-primary">
                  Guardar contrato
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
  $(document).ready(function () {
      $('#clasificacion_laboral').select2({
          theme: 'bootstrap4',
          placeholder: "Seleccione una clasificación",
          allowClear: true
      });
  });
</script>
@endpush