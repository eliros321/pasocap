@extends('layouts.app')

@section('content_header')
    <h1>Proyectos</h1>
@stop

@section('content')
    <div class="row">
  <div class="col-md-12">
    <div class="card">

      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Proyectos</h3>

        {{-- Botón NUEVO (Bootstrap 4) --}}
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalProyecto">
          <i class="fa fa-plus"></i> Nuevo proyecto
        </button>
      </div>

      <div class="card-body">
        {{-- Mensaje flash --}}
        @if(session('ok'))
          <div class="alert alert-success">{{ session('ok') }}</div>
        @endif

        <table id="tablaProyectos" class="table table-striped table-bordered w-100">
        <thead>
          <tr>
            <th>#</th>
            <th>Proyecto</th>
            <th>Código</th>
            <th>Descripción</th>
            <th style="width:120px">Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      </div>

    </div>
  </div>
</div>

{{-- Modal único: crear/editar --}}
<div class="modal fade" id="modalProyecto" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formProyecto">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      @csrf
      <input type="hidden" name="id" id="proy_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Nuevo proveedor</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
            <small class="text-danger d-none" id="err_nombre"></small>
          </div>
          <div class="form-group">
            <label>Código</label>
            <input type="text" name="codigo" id="codigo" class="form-control">
            <small class="text-danger d-none" id="err_codigo"></small>
          </div>
          <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="2" class="form-control"></textarea>
            <small class="text-danger d-none" id="err_descripcion"></small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection


@push('styles')
<!--link rel="stylesheet" href="{{ asset('datatables/css/jquery.dataTables.min.css') }}"-->
<link rel="stylesheet" href="{{ asset('datatables/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('datatables/css/responsive.bootstrap4.min.css') }}"> 
<link rel="stylesheet" href="{{ asset('datatables/css/buttons.bootstrap4.min.css') }}">
{{-- Toastr (notificaciones) --}}
  <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
@endpush


@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <script>
// Comprobar que cargó
document.addEventListener('DOMContentLoaded', function () {
  if (window.toastr) {
    // Opcional: opciones por defecto
    toastr.options = { "positionClass": "toast-bottom-right", "progressBar": true };
    // toastr.success('Toastr OK'); // prueba
  } else {
    console.error('toastr no está cargado');
  }
});
</script>
<script>
$(function () {
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });

  const table = $('#tablaProyectos').DataTable({
    ajax: '{{ route('proyectos.list') }}',
    processing: true,
    responsive: true,
    ordering: false,
    columns: [
      { data: null, render: (d,t,r,m) => m.row + 1 },
      { data: 'nombre' },
      { data: 'codigo', defaultContent: '' },
      { data: 'descripcion', defaultContent: '' },
      {
        data: null, orderable:false,
        render: row => `   
            <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">
              <i class="fa fa-edit"></i>
            </button>
            <button type="button" class="btn btn-sm btn-danger btn-del" data-id="${row.id}">
              <i class="fa fa-trash"></i>
            </button>`
      }
    ]
  });

  function clearErrors(){ $('#err_nombre,#err_codigo,#err_descripcion').addClass('d-none').text(''); }

  $('#btnNuevo').on('click', function(){
    clearErrors();
    $('#modalTitle').text('Nuevo proyecto');
    $('#proy_id').val('');
    $('#formProyecto')[0].reset();
  });

 $('#tablaProyectos').on('click', '.btn-edit', function (e) {
  e.preventDefault(); e.stopPropagation();
    clearErrors();
    const data = table.row($(this).closest('tr')).data();
    $('#modalTitle').text('Editar proyecto');
    $('#proy_id').val(data.id);
    $('#nombre').val(data.nombre);
    $('#codigo').val(data.codigo);
    $('#descripcion').val(data.descripcion);
    $('#modalProyecto').modal('show');
  });

  $('#formProyecto').on('submit', function(e){
    e.preventDefault(); clearErrors();
    const id = $('#proy_id').val();
    const url  = id ? `{{ url('proyectos') }}/${id}` : `{{ route('proyectos.store') }}`;
    const type = id ? 'PUT' : 'POST';
    const payload = { nombre:$('#nombre').val(), codigo:$('#codigo').val(), descripcion:$('#descripcion').val() };

    $('#btnGuardar').prop('disabled', true);
    $.ajax({ url, type, data: payload })
      .done(res => { $('#modalProyecto').modal('hide'); table.ajax.reload(null,false); toastr.success(res.message); })
      .fail(xhr => {
        if (xhr.status === 422) {
          const e = xhr.responseJSON.errors||{};
          if (e.nombre) $('#err_nombre').removeClass('d-none').text(e.nombre[0]);
          if (e.codigo) $('#err_codigo').removeClass('d-none').text(e.codigo[0]);
          if (e.descripcion) $('#err_descripcion').removeClass('d-none').text(e.descripcion[0]);
          toastr.error('Revisa los campos');
        } else { toastr.error('Ocurrió un error'); }
      })
      .always(() => $('#btnGuardar').prop('disabled', false));
  });

  $('#tablaProyectos').on('click','.btn-del', function(){
    const id = $(this).data('id');
    if(!confirm('¿Eliminar este proyecto?')) return;
    $.ajax({ url: `{{ url('proyectos') }}/${id}`, type:'DELETE' })
      .done(res => { table.ajax.reload(null,false); toastr.success(res.message); })
      .fail(() => toastr.error('No se pudo eliminar'));
  });
});
</script>
@endpush