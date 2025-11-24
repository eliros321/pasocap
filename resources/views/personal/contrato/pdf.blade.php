<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contrato {{ $contrato->id }}</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      margin: 25px;
    }
    h2, h4 {
      margin: 0;
      padding: 0;
    }
    .contrato-wrapper {
      width: 100%;
    }
    table {
      border-collapse: collapse;
    }
    td {
      vertical-align: top;
    }
  </style>
</head>
<body>
  @include('personal.contrato.partials.plantilla_contratos', ['contrato' => $contrato])
</body>
</html>
