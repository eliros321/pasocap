@extends('layouts.app')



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
      <table id="tablaGestion" class="table table-striped table-hover table-bordered w-100">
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
<div class="modal fade" id="modalGestion" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formGestion">
      @csrf
      <input type="hidden" id="gestion_id">

      <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">Nueva gestión</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span>&times;</span>
            </button>
        </div>

        <div class="modal-body">

          <div class="form-group mb-3">
              <label>Proyecto *</label>
              <select class="form-control select2" name="proyecto_id" id="proyecto_id">
                  @foreach($data as $row)
                      <option value="{{ $row->id }}">{{ strtoupper($row->nombre) }}</option>
                  @endforeach
              </select>
              <small class="text-danger d-none" id="err_proyecto_id"></small>
          </div>

          <div class="row">
              <div class="col-md-6 mb-3">
                  <label>Fecha inicio *</label>
                  <input type="date" class="form-control" id="fecha_inicio">
                  <small class="text-danger d-none" id="err_fecha_inicio"></small>
              </div>

              <div class="col-md-6 mb-3">
                  <label>Fecha fin</label>
                  <input type="date" class="form-control" id="fecha_fin">
                  <small class="text-danger d-none" id="err_fecha_fin"></small>
              </div>
          </div>

          <div class="row">
              <div class="col-md-4 mb-3">
                  <label>Presupuesto inicial</label>
                  <input type="number" class="form-control" id="presupuesto_inicial">
              </div>

              <div class="col-md-4 mb-3">
                  <label>Presupuesto actual</label>
                  <input type="number" class="form-control" id="presupuesto_actual">
              </div>

              <div class="col-md-4 mb-3">
                  <label>Presupuesto restante</label>
                  <input type="number" class="form-control" id="presupuesto_restante">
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

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<!-- Select2 Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet"/>
@endpush

@push('js')


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Responsive -->
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

<!-- Botón Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<!-- Botón PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


  <script>

    $(document).ready(function () {

    // ------------------------------
    // Select2 optimizado dentro del modal
    // ------------------------------
   

    $('#proyecto_id').select2({
        theme: "bootstrap-5",
        allowClear: true,
        dropdownParent: $('#modalGestion')
    });

    // ------------------------------
    // Funciones helpers
    // ------------------------------
    function formatFecha(fecha) {
        if (!fecha) return "";
        let f = new Date(fecha);
        return f.toLocaleDateString("es-BO");
    }

    function formatMoneda(valor) {
        if (!valor) return "0.00";
        return Number(valor).toLocaleString("es-BO", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function clearErrors() {
        $('.text-danger').addClass('d-none').text('');
    }

    // ------------------------------
    // Inicializar DataTable
    // ------------------------------
    const table = $('#tablaGestion').DataTable({
      ajax: '{{ route("gestion.list") }}',
      processing: true,
      responsive: true,
      ordering: false,

      dom:
          '<"row mb-3"' +
              '<"col-sm-12 col-md-4"l>' +
              '<"col-sm-12 col-md-4"f>' +
              '<"col-sm-12 col-md-4 text-end"B>' +
          '>' +
          '<"row"' +
              '<"col-sm-12"tr>' +
          '>' +
          '<"row mt-3"' +
              '<"col-sm-12 col-md-5"i>' +
              '<"col-sm-12 col-md-7"p>' +
          '>',    

      lengthMenu: [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "Todos"]
      ],
      pageLength: 10,

      buttons: [
          { extend: 'copy', className: 'btn btn-secondary btn-sm' },
          { extend: 'excel', className: 'btn btn-success btn-sm' },
          { extend: 'pdf', className: 'btn btn-danger btn-sm' },
          { extend: 'print', className: 'btn btn-info btn-sm' }
      ],

      language: { url: '{{ asset("js/i18n/es-ES.json") }}' },

      columns: [
          { data: null, render: (d, t, r, m) => m.row + 1 },
          { data: 'proyecto.nombre' },
          { data: 'fecha_inicio', render: f => formatFecha(f) },
          { data: 'fecha_fin', render: f => formatFecha(f) },
          { data: 'presupuesto_inicial', render: v => formatMoneda(v) },
          { data: 'presupuesto_actual', render: v => formatMoneda(v) },
          { data: 'presupuesto_restante', render: v => formatMoneda(v) },
          {
              data: null,
              orderable: false,
              render: row => `
                  <button class="btn btn-warning btn-sm btn-edit">
                      <i class="fa fa-edit"></i>
                  </button>
                  <button class="btn btn-danger btn-sm btn-del">
                      <i class="fa fa-trash"></i>
                  </button>`
          }
      ]
  });

    // ------------------------------
    // EDITAR
    // ------------------------------
    $('#formGestion').on('submit', function (e) {
    e.preventDefault();

    let id = $('#gestion_id').val();
    let url = id ? `/gestion-proyectos/${id}` : `/gestion-proyectos`;
    let method = id ? "PUT" : "POST";

    $.ajax({
        url: url,
        method: method,
        data: {
            _token: '{{ csrf_token() }}',
            proyecto_id: $('#proyecto_id').val(),
            fecha_inicio: $('#fecha_inicio').val(),
            fecha_fin: $('#fecha_fin').val(),
            presupuesto_inicial: $('#presupuesto_inicial').val(),
            presupuesto_actual: $('#presupuesto_actual').val(),
            presupuesto_restante: $('#presupuesto_restante').val(),
        },
        success: function (res) {
            Swal.fire("Éxito", res.message, "success");
            $('#modalGestion').modal('hide');
            $('#formGestion')[0].reset();
            $('#proyecto_id').val(null).trigger('change');
            table.ajax.reload();
        },
        error: function (xhr) {
            Swal.fire("Error", "No se pudo guardar la información", "error");
        }
    });
});

    // ------------------------------
    // ELIMINAR - SweetAlert2 profesional
    // ------------------------------
    $('#tablaGestion').on('click', '.btn-del', function () {

        let row = table.row($(this).closest('tr')).data();
        
        Swal.fire({
            title: "¿Eliminar gestión?",
            text: "Esta acción no se puede deshacer.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Eliminar",
            cancelButtonText: "Cancelar",
            confirmButtonColor: "#d33"
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: `/gestion-proyectos/${row.id}`,
                    method: "DELETE",
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (res) {
                        Swal.fire("Eliminado", res.message, "success");
                        table.ajax.reload();
                    },
                    error: function () {
                        Swal.fire("Error", "No se pudo eliminar", "error");
                    }
                });

            }
        });
    });

});
  </script>
@endpush