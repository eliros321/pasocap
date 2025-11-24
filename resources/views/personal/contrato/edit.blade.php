@extends('layouts.app')
@section('plugins.Select2', true)
@section('plugins.Select2Bootstrap4', true)

@section('content')
{{-- DATOS DEL EMPLEADO --}}
<div class="card mb-3">
  <div class="card-header">
    <strong>Datos del empleado</strong>
  </div>
  <div class="card-body">
    <div class="row mb-2">
      <div class="col-md-4">
        <label>Nombre</label>
        <input type="text" name="user_name" class="form-control"
               value="{{ old('user_name', $contrato->user->name ?? '') }}">
      </div>
      <div class="col-md-4">
        <label>Apellido paterno</label>
        <input type="text" name="user_firstname" class="form-control"
               value="{{ old('user_firstname', $contrato->user->firstname ?? '') }}">
      </div>
      <div class="col-md-4">
        <label>Apellido materno</label>
        <input type="text" name="user_lastname" class="form-control"
               value="{{ old('user_lastname', $contrato->user->lastname ?? '') }}">
      </div>
    </div>

    <div class="row mb-2">
      <div class="col-md-6">
        <label>CI</label>
        <input type="text" name="user_ci" class="form-control"
               value="{{ old('user_ci', $contrato->user->ci ?? '') }}">
      </div>
      <div class="col-md-6">
        <label>Teléfono</label>
        <input type="text" name="user_telefono" class="form-control"
               value="{{ old('user_telefono', $contrato->user->telefono ?? '') }}">
      </div>
    </div>

    <div class="mb-2">
      <label>Dirección</label>
      <input type="text" name="user_direccion" class="form-control"
             value="{{ old('user_direccion', $contrato->user->direccion ?? '') }}">
    </div>
  </div>
</div>

@endsection

@push('js')
<script>
$('.select2').select2({ theme: "bootstrap4" });
</script>
@endpush
