@php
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

  $empleado = $contrato->user;
  $gestion  = $contrato->gproyecto;
  $proyecto = $gestion?->proyecto;
@endphp

<div class="contrato-wrapper">
  <h2 style="text-align:center; margin-bottom: 5px;">CONTRATO DE TRABAJO</h2>
  <h4 style="text-align:center; margin-top:0;">
    Nº {{ $contrato->id }}
  </h4>

  <hr>

  <h4>1. Datos del trabajador</h4>
  <table width="100%" cellpadding="4" cellspacing="0">
    <tr>
      <td width="30%"><strong>Nombre completo:</strong></td>
      <td width="70%">
        {{ $empleado->name ?? '' }} {{ $empleado->firstname ?? '' }} {{ $empleado->lastname ?? '' }}
      </td>
    </tr>
    <tr>
      <td><strong>CI:</strong></td>
      <td>
        {{ $empleado->ci ?? '-' }}
        @if(!empty($empleado->exp))
          ({{ $empleado->exp }})
        @endif
      </td>
    </tr>
    <tr>
      <td><strong>Teléfono:</strong></td>
      <td>{{ $empleado->telefono ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Dirección:</strong></td>
      <td>{{ $empleado->direccion ?? '-' }}</td>
    </tr>
  </table>

  <br>

  <h4>2. Proyecto y gestión</h4>
  <table width="100%" cellpadding="4" cellspacing="0">
    <tr>
      <td width="30%"><strong>Proyecto:</strong></td>
      <td width="70%">
        @if($proyecto)
          {{ $proyecto->nombre }}
          @if(!empty($proyecto->codigo))
            ({{ $proyecto->codigo }})
          @endif
        @else
          Sin proyecto asociado
        @endif
      </td>
    </tr>
    @if($gestion)
      <tr>
        <td><strong>ID gestión:</strong></td>
        <td>{{ $gestion->id }}</td>
      </tr>
      <tr>
        <td><strong>Inicio gestión:</strong></td>
        <td>{{ optional($gestion->fecha_inicio)->format('d/m/Y') ?? '-' }}</td>
      </tr>
      <tr>
        <td><strong>Fin gestión:</strong></td>
        <td>{{ optional($gestion->fecha_fin)->format('d/m/Y') ?? '-' }}</td>
      </tr>
    @endif
  </table>

  <br>

  <h4>3. Condiciones del contrato</h4>
  <table width="100%" cellpadding="4" cellspacing="0">
    <tr>
      <td width="30%"><strong>Fecha ingreso:</strong></td>
      <td width="70%">{{ optional($contrato->fecha_ingreso)->format('d/m/Y') ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Fecha retiro:</strong></td>
      <td>{{ optional($contrato->fecha_retiro)->format('d/m/Y') ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Motivo retiro:</strong></td>
      <td>{{ $motivos[$contrato->motivo_retiro] ?? 'No especificado' }}</td>
    </tr>
    <tr>
      <td><strong>Sucursal:</strong></td>
      <td>{{ $sucursales[$contrato->sucursal] ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Clasificación laboral:</strong></td>
      <td>{{ $clasificacion[$contrato->clasificacion_laboral] ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Cargo:</strong></td>
      <td>{{ $contrato->cargo ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Modalidad:</strong></td>
      <td>{{ $modalidades[$contrato->modalidad_contrato] ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Tipo de contrato:</strong></td>
      <td>{{ $tiposContrato[$contrato->tipo_contrato] ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Días pagados:</strong></td>
      <td>{{ $contrato->dias_pagados ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Horas pagadas:</strong></td>
      <td>{{ $horas[$contrato->horas_pagados] ?? '-' }}</td>
    </tr>
  </table>

  <br>

  <h4>4. Aspecto salarial</h4>
  <table width="100%" cellpadding="4" cellspacing="0">
    <tr>
      <td width="30%"><strong>Sueldo básico:</strong></td>
      <td width="70%">{{ number_format($contrato->sueldo_basico ?? 0, 2, ',', '.') }} Bs</td>
    </tr>
    <tr>
      <td><strong>Bono:</strong></td>
      <td>{{ number_format($contrato->bono ?? 0, 2, ',', '.') }} Bs</td>
    </tr>
    <tr>
      <td><strong>Bono antigüedad:</strong></td>
      <td>{{ number_format($contrato->bono_antiguedad ?? 0, 2, ',', '.') }} Bs</td>
    </tr>
    <tr>
      <td><strong>Haber básico:</strong></td>
      <td>{{ number_format($contrato->haber_basico ?? 0, 2, ',', '.') }} Bs</td>
    </tr>
  </table>

  <br>

  <h4>5. Otros datos</h4>
  <table width="100%" cellpadding="4" cellspacing="0">
    <tr>
      <td width="30%"><strong>Turno:</strong></td>
      <td width="70%">{{ $turnos[$contrato->turno] ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Estado:</strong></td>
      <td>{{ $estados[$contrato->estado] ?? $contrato->estado }}</td>
    </tr>
    <tr>
      <td><strong>Fecha registro:</strong></td>
      <td>{{ optional($contrato->created_at)->format('d/m/Y H:i') }}</td>
    </tr>
    <tr>
      <td><strong>Última actualización:</strong></td>
      <td>{{ optional($contrato->updated_at)->format('d/m/Y H:i') }}</td>
    </tr>
  </table>

  <br><br>

  <table width="100%" cellpadding="40" cellspacing="0">
    <tr>
      <td width="50%" style="text-align:center;">
        _______________________________<br>
        Firma Trabajador
      </td>
      <td width="50%" style="text-align:center;">
        _______________________________<br>
        Representante PASOCAP
      </td>
    </tr>
  </table>
</div>
