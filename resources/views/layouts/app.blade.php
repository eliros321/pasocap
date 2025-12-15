@extends('adminlte::page')

{{-- Desactivar DataTables y Select2 antiguos de AdminLTE --}}
@section('plugins.Datatables', false)
@section('plugins.DatatablesPlugins', false)
@section('plugins.Select2', false)
@section('plugins.Select2Bootstrap4', false)

@section('title', 'PASOCAP')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Welcome to this beautiful admin panel.</p>
@stop

@section('css')
    {{-- Estilos personalizados, NO cargar DataTables antiguos --}}
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stop