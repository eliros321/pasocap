@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">
          Contrato N° {{ $contrato->id }}
          – {{ $contrato->user->name ?? '' }} {{ $contrato->user->firstname ?? '' }} {{ $contrato->user->lastname ?? '' }}
      </h3>

      <div class="btn-group">

          {{-- Volver --}}
          <a href="{{ route('contratos.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Volver
          </a>

          {{-- Editar --}}
          <a href="{{ route('contratos.edit', Crypt::encryptString($contrato->id)) }}" class="btn btn-primary btn-sm">
            <i class="fa fa-edit"></i> Editar
          </a>

          {{-- Impresión HTML --}}
          <a href="{{ route('contratos.imprimir', $contrato->id) }}" 
            class="btn btn-info btn-sm" target="_blank">
            <i class="fa fa-print"></i> Imprimir
          </a>

          {{-- PDF --}}
          <a href="{{ route('contratos.pdf', $contrato->id) }}" 
            class="btn btn-danger btn-sm" target="_blank">
            <i class="fa fa-file-pdf"></i> PDF
          </a>

      </div>
    </div>

    @php
      // Mapas de enums para mostrar texto legible
      $motivos = [
        '0'  => '0 - Ninguno / No aplica',
        '1'  => '1 - Retiro voluntario del trabajador',
        '2'  => '2 - Vencimiento de contrato',
        '3'  => '3 - Conclusión de obra',
        '4'  => '4 - Perjuicio material intencional en instrumentos de trabajo',
        '5'  => '5 - Revelación de secretos industriales',
        '6'  => '6 - Omisiones o imprudencias que afecten seguridad o higiene industrial',
        '7'  => '7 - Inasistencia injustificada de más de seis días continuos',
        '8'  => '8 - Incumplimiento total o parcial del convenio',
        '9'  => '9 - Robo o hurto cometido por el trabajador',
        '10' => '10 - Retiro forzoso',
      ];

      $sucursales = [
        '1' => 'Sucursal 1',
        '2' => 'Sucursal 2',
      ];

      $clasificacion = [
        '1'  => '1 - Ocupaciones de dirección en la administración pública y empresas',
        '2'  => '2 - Ocupaciones de profesionales científicos e intelectuales',
        '3'  => '3 - Ocupaciones de técnicos y profesionales de apoyo',
        '4'  => '4 - Empleados de oficina',
        '5'  => '5 - Trabajadores de los servicios y vendedores del comercio',
        '6'  => '6 - Productores y trabajadores en agricultura, pecuaria, agropecuaria y pesca',
        '7'  => '7 - Trabajadores industria extractiva, construcción, manufactura y oficios',
        '8'  => '8 - Operadores de instalaciones y maquinarias',
        '9'  => '9 - Trabajadores no calificados',
        '10' => '10 - Fuerzas armadas',
      ];

      $modalidades = [
        '1' => '1 - Tiempo indefinido',
        '2' => '2 - A plazo fijo',
        '3' => '3 - Por temporada',
        '4' => '4 - Por realización de obra o servicio',
        '5' => '5 - Condicional o eventual',
      ];

      $tiposContrato = [
        '1' => '1 - Tiempo indefinido',
        '2' => '2 - A plazo fijo',
      ];

      $horas = [
        '4' => '4 horas',
        '8' => '8 horas',
      ];

      $turnos = [
        'continuo' => 'Continuo',
        'oficina'  => 'Oficina',
      ];

      $estados = [
        'activo'     => 'Activo',
        'finalizado' => 'Finalizado',
      ];

      $gestion = $contrato->gproyecto;
      $proyecto = $gestion?->proyecto;
    @endphp

    <div class="card-body">

      {{-- Sección: Datos del empleado --}}
      <div class="card mb-3">
        <div class="card-header">
          <strong>Datos del empleado</strong>
        </div>
        <div class="card-body">
          <div class="row mb-2">
            <div class="col-md-4"><strong>Nombre completo:</strong></div>
            <div class="col-md-8">
              {{ $contrato->user->name ?? '' }} {{ $contrato->user->firstname ?? '' }} {{ $contrato->user->lastname ?? '' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>CI:</strong></div>
            <div class="col-md-8">
              {{ $contrato->user->ci ?? '-' }}
              @if(!empty($contrato->user->exp))
                ({{ $contrato->user->exp }})
              @endif
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Teléfono:</strong></div>
            <div class="col-md-8">{{ $contrato->user->telefono ?? '-' }}</div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Dirección:</strong></div>
            <div class="col-md-8">{{ $contrato->user->direccion ?? '-' }}</div>
          </div>
        </div>
      </div>

      {{-- Sección: Datos del proyecto --}}
      <div class="card mb-3">
        <div class="card-header">
          <strong>Datos del proyecto</strong>
        </div>
        <div class="card-body">
          <div class="row mb-2">
            <div class="col-md-4"><strong>Proyecto:</strong></div>
            <div class="col-md-8">
              @if($proyecto)
                {{ $proyecto->nombre }}
                @if(!empty($proyecto->codigo))
                  ({{ $proyecto->codigo }})
                @endif
              @else
                <span class="text-muted">Sin proyecto asociado</span>
              @endif
            </div>
          </div>

          @if($gestion)
            <div class="row mb-2">
              <div class="col-md-4"><strong>Gestión de proyecto ID:</strong></div>
              <div class="col-md-8">{{ $gestion->id }}</div>
            </div>
            <div class="row mb-2">
              <div class="col-md-4"><strong>Fecha inicio gestión:</strong></div>
              <div class="col-md-8">
                {{ optional($gestion->fecha_inicio)->format('d/m/Y') ?? '-' }}
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-4"><strong>Fecha fin gestión:</strong></div>
              <div class="col-md-8">
                {{ optional($gestion->fecha_fin)->format('d/m/Y') ?? '-' }}
              </div>
            </div>
          @endif
        </div>
      </div>

      {{-- Sección: Detalle del contrato --}}
      <div class="card">
        <div class="card-header">
          <strong>Detalle del contrato</strong>
        </div>
        <div class="card-body">

          <div class="row mb-2">
            <div class="col-md-4"><strong>Fecha de ingreso:</strong></div>
            <div class="col-md-8">
              {{ optional($contrato->fecha_ingreso)->format('d/m/Y') ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Fecha de retiro:</strong></div>
            <div class="col-md-8">
              {{ optional($contrato->fecha_retiro)->format('d/m/Y') ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Motivo de retiro:</strong></div>
            <div class="col-md-8">
              {{ $motivos[$contrato->motivo_retiro] ?? 'No especificado' }}
            </div>
          </div>

          <hr>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Sucursal:</strong></div>
            <div class="col-md-8">
              {{ $sucursales[$contrato->sucursal] ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Clasificación laboral:</strong></div>
            <div class="col-md-8">
              {{ $clasificacion[$contrato->clasificacion_laboral] ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Cargo:</strong></div>
            <div class="col-md-8">
              {{ $contrato->cargo ?: '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Modalidad de contrato:</strong></div>
            <div class="col-md-8">
              {{ $modalidades[$contrato->modalidad_contrato] ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Tipo de contrato:</strong></div>
            <div class="col-md-8">
              {{ $tiposContrato[$contrato->tipo_contrato] ?? '-' }}
            </div>
          </div>

          <hr>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Días pagados:</strong></div>
            <div class="col-md-8">
              {{ $contrato->dias_pagados ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Horas pagadas:</strong></div>
            <div class="col-md-8">
              {{ $horas[$contrato->horas_pagados] ?? '-' }}
            </div>
          </div>

          <hr>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Sueldo básico:</strong></div>
            <div class="col-md-8">
              {{ number_format($contrato->sueldo_basico ?? 0, 2, ',', '.') }} Bs
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Bono:</strong></div>
            <div class="col-md-8">
              {{ number_format($contrato->bono ?? 0, 2, ',', '.') }} Bs
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Bono de antigüedad:</strong></div>
            <div class="col-md-8">
              {{ number_format($contrato->bono_antiguedad ?? 0, 2, ',', '.') }} Bs
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Haber básico (inicio contrato):</strong></div>
            <div class="col-md-8">
              {{ number_format($contrato->haber_basico ?? 0, 2, ',', '.') }} Bs
            </div>
          </div>

          <hr>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Turno:</strong></div>
            <div class="col-md-8">
              {{ $turnos[$contrato->turno] ?? '-' }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Estado del contrato:</strong></div>
            <div class="col-md-8">
              @php $estado = $contrato->estado; @endphp
              <span class="badge badge-{{ $estado === 'activo' ? 'success' : 'secondary' }}">
                {{ $estados[$estado] ?? $estado }}
              </span>
            </div>
          </div>

          <hr>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Creado el:</strong></div>
            <div class="col-md-8">
              {{ optional($contrato->created_at)->format('d/m/Y H:i') }}
            </div>
          </div>

          <div class="row mb-2">
            <div class="col-md-4"><strong>Última actualización:</strong></div>
            <div class="col-md-8">
              {{ optional($contrato->updated_at)->format('d/m/Y H:i') }}
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection