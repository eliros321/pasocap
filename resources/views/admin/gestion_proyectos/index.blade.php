@extends('layouts.app')
@section('plugins.Select2', true)
@section('plugins.Select2Bootstrap4', true)

@section('content_header')
  <h1>Gestión de Proyectos</h1>
@stop

@section('content')
<div class="container-fluid px-0">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Gestión de Proyectos</h3>
      <button id="btnNuevoGestion" class="btn btn-primary" data-toggle="modal" data-target="#modalGestion">
        <i class="fa fa-plus"></i> Nuevo
      </button>
    </div>

    <div class="card-body">
      <table id="tablaGestion" class="table table-striped table-bordered w-100">
        <thead>
          <tr>
            <th>#</th>
            <th>Proyecto</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Inicial</th>
            <th>Actual</th>
            <th>Restante</th>
            <th style="width:120px">Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal crear/editar gestión --}}
<div class="modal fade" id="modalGestion" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formGestion">
      @csrf
      <input type="hidden" id="gestion_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Nueva gestión</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>

        <div class="modal-body">
            <div class="form-group">
                <label>Proyecto *</label>
                <select class="form-control select2" name="proyecto_id" id="proyecto_id">
                    @foreach($data as $row)
                        <option value="{{ $row->id }}">
                            {{ strtoupper($row->nombre) }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger d-none" id="err_proyecto"></small>
            
           
            <small class="text-danger d-none" id="err_proyecto_id"></small>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Fecha inicio *</label>
              <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
              <small class="text-danger d-none" id="err_fecha_inicio"></small>
            </div>
            <div class="form-group col-md-6">
              <label>Fecha fin</label>
              <input type="date" name="fecha_fin" id="fecha_fin" class="form-control">
              <small class="text-danger d-none" id="err_fecha_fin"></small>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Presupuesto inicial</label>
              <input type="number" step="0.01" min="0" name="presupuesto_inicial" id="presupuesto_inicial" class="form-control">
              <small class="text-danger d-none" id="err_presupuesto_inicial"></small>
            </div>
            <div class="form-group col-md-4">
              <label>Presupuesto actual</label>
              <input type="number" step="0.01" min="0" name="presupuesto_actual" id="presupuesto_actual" class="form-control">
              <small class="text-danger d-none" id="err_presupuesto_actual"></small>
            </div>
            <div class="form-group col-md-4">
              <label>Presupuesto restante</label>
              <input type="number" step="0.01" min="0" name="presupuesto_restante" id="presupuesto_restante" class="form-control">
              <small class="text-danger d-none" id="err_presupuesto_restante"></small>
            </div>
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

@push('css')
 
@endpush

@push('js')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>

    $(document).ready(function() {
        // Inicializa select2 solo cuando el modal se muestra
        $('#modalGestion').on('shown.bs.modal', function() {
            $('#proyecto_id').select2({
                theme: 'bootstrap4',
                placeholder: 'Seleccione un proyecto',
                allowClear: true
            });
        });
    });



  $(function () {
    // CSRF
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // DataTable
    const table = $('#tablaGestion').DataTable({
      ajax: '{{ route('gestion.list') }}',
      processing: true,
      responsive: true,
      ordering: false,
      columns: [
        { data: null, render: (d,t,r,m) => m.row + 1 },
        { data: 'proyecto.nombre', defaultContent: '' },
        { data: 'fecha_inicio' },
        { data: 'fecha_fin', defaultContent: '' },
        { data: 'presupuesto_inicial', defaultContent: '' },
        { data: 'presupuesto_actual', defaultContent: '' },
        { data: 'presupuesto_restante', defaultContent: '' },
        {
          data: null, orderable:false,
          render: row => `
            <button type="button" class="btn btn-sm btn-warning btn-edit"><i class="fa fa-edit"></i></button>
            <button type="button" class="btn btn-sm btn-danger btn-del"><i class="fa fa-trash"></i></button>
          `
        }
      ],
      language: { url: '{{ asset('js/i18n/es-ES.json') }}' } // usa el archivo local de idioma
    });

    // Select2 - AJAX
    
    // Helper
    function clearErrors() {
      $('#err_proyecto_id,#err_fecha_inicio,#err_fecha_fin,#err_presupuesto_inicial,#err_presupuesto_actual,#err_presupuesto_restante')
        .addClass('d-none').text('');
    }

    // Nuevo
    $('#btnNuevoGestion').on('click', function () {
      clearErrors();
      $('#modalTitle').text('Nueva gestión');
      $('#gestion_id').val('');
      $('#formGestion')[0].reset();
    });

    $('#modalGestion').on('hidden.bs.modal', function() {
        $('#proyecto_id').select2('destroy');
    });

    // Editar
    $('#tablaGestion').on('click', '.btn-edit', function (e) {
        e.preventDefault(); e.stopPropagation();
        clearErrors();

        const row = table.row($(this).closest('tr')).data();

        $('#modalTitle').text('Editar gestión');
        $('#gestion_id').val(row.id);
        $('#fecha_inicio').val(row.fecha_inicio);
        $('#fecha_fin').val(row.fecha_fin || '');
        $('#presupuesto_inicial').val(row.presupuesto_inicial ?? '');
        $('#presupuesto_actual').val(row.presupuesto_actual ?? '');
        $('#presupuesto_restante').val(row.presupuesto_restante ?? '');

        // Setear select2 con la opción correcta
        $('#proyecto_id').val(row.proyecto_id).trigger('change'); // Actualiza el valor del select2 y dispara el evento para actualizar la vista

        // Reinicia select2 para que no se quede bloqueado
        $('#proyecto_id').select2({
            theme: 'bootstrap4',
            placeholder: 'Seleccione un proyecto',
            allowClear: true
        });

        $('#modalGestion').modal('show');
    });

    // Guardar (crear/editar)
    $('#formGestion').on('submit', function (e) {
      e.preventDefault(); clearErrors();

      const id   = $('#gestion_id').val();
      const url  = id ? `{{ url('gestion-proyectos') }}/${id}` : `{{ route('gestion.store') }}`;
      const type = id ? 'PUT' : 'POST';

      const payload = {
        proyecto_id: $('#proyecto_id').val(),
        fecha_inicio: $('#fecha_inicio').val(),
        fecha_fin: $('#fecha_fin').val(),
        presupuesto_inicial: $('#presupuesto_inicial').val(),
        presupuesto_actual: $('#presupuesto_actual').val(),
        presupuesto_restante: $('#presupuesto_restante').val()
      };

      $('#btnGuardar').prop('disabled', true);

      $.ajax({ url, method: type, data: payload })
        .done(res => {
          $('#modalGestion').modal('hide');
          table.ajax.reload(null, false);
          if (window.toastr) toastr.success(res.message || 'Guardado con éxito');
        })
        .fail(xhr => {
          if (xhr.status === 422) {
            const e = xhr.responseJSON.errors || {};
            if (e.proyecto_id)          $('#err_proyecto_id').removeClass('d-none').text(e.proyecto_id[0]);
            if (e.fecha_inicio)         $('#err_fecha_inicio').removeClass('d-none').text(e.fecha_inicio[0]);
            if (e.fecha_fin)            $('#err_fecha_fin').removeClass('d-none').text(e.fecha_fin[0]);
            if (e.presupuesto_inicial)  $('#err_presupuesto_inicial').removeClass('d-none').text(e.presupuesto_inicial[0]);
            if (e.presupuesto_actual)   $('#err_presupuesto_actual').removeClass('d-none').text(e.presupuesto_actual[0]);
            if (e.presupuesto_restante) $('#err_presupuesto_restante').removeClass('d-none').text(e.presupuesto_restante[0]);
            if (window.toastr) toastr.error('Revisa los campos');
          } else {
            if (window.toastr) toastr.error('Ocurrió un error');
          }
        })
        .always(() => $('#btnGuardar').prop('disabled', false));
    });

    // Eliminar
    $('#tablaGestion').on('click', '.btn-del', function (e) {
      e.preventDefault(); e.stopPropagation();
      const row = table.row($(this).closest('tr')).data();
      if (!confirm('¿Eliminar esta gestión?')) return;

      $.ajax({ url: `{{ url('gestion-proyectos') }}/${row.id}`, method: 'DELETE' })
        .done(res => { table.ajax.reload(null, false); if (window.toastr) toastr.success(res.message); })
        .fail(() => { if (window.toastr) toastr.error('No se pudo eliminar'); });
    });
  });



  </script>
@endpush