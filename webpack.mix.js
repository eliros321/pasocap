const mix = require('laravel-mix');

// Copiar los archivos JS de DataTables desde node_modules a public/datatables/js/
mix.copy('node_modules/datatables.net/js/dataTables.min.js', 'public/datatables/js/dataTables.min.js')
   .copy('node_modules/datatables.net/js/dataTables.js', 'public/datatables/js/dataTables.js');