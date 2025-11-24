@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Crypt;
@endphp

@section('content')
<div class="container-fluid px-0">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Gestión de Proyectos</h3>
       <a href="{{url('/empleados/create')}}" class="btn btn-primary btn-sm" title="Crear"><i class="fa fa-plus"></i> Nuevo Contrato</a>
    </div>

    <div class="card-body">
      <table id="tablaGestion" class="table table-striped table-bordered w-100">
        <thead>
          <tr>
            <th>Empleado</th>
            <th>Proyectos</th>
            <th class="text-center" style="width: 220px;">Opciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($empleados as $empleado)
            <tr>
              <td>
                {{ $empleado->name ?? '' }} {{ $empleado->firstname ?? '' }} {{ $empleado->lastname ?? '' }}
              </td>

              <td>
                @if($empleado->contratos->isEmpty())
                  <span class="text-muted">Sin contratos</span>
                @else
                  @foreach($empleado->contratos as $contrato)
                    @php
                      $gp   = $contrato->gproyecto;
                      $proy = $gp?->proyecto;
                    @endphp

                    @if($gp && $proy)
                      <a href="{{ route('contratos.show', $contrato->id) }}">
                        {{ $proy->nombre }}
                      </a>
                      @if(!$loop->last)
                        , <br>
                      @endif
                    @endif
                  @endforeach
                @endif
              </td>

              <td class="text-center">
                {{-- Botón: añadir contrato para este empleado --}}
                
                {{-- Botón: editar datos personales del empleado --}}
                <a href="{{ route('empleados.edit', $empleado->id) }}"
                   class="btn btn-warning btn-sm mb-1">
                  <i class="fa fa-user-edit"></i> Editar datos
                </a>

                {{-- (Opcional) Ver todos los contratos del empleado --}}
                {{-- <a href="{{ route('contratos.index', ['empleado' => $empleado->id]) }}"
                   class="btn btn-info btn-sm mb-1">
                  <i class="fa fa-list"></i> Ver contratos
                </a> --}}
              </td>
            </tr>
          @endforeach
        </tbody>
        </table>
    </div>
  </div>
</div>
@endsection

@push('css')
 
@endpush

@push('js')



  <script>

  



  </script>
@endpush