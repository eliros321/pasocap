@extends('adminlte::page')

@section('title', 'PASOCAP')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Welcome to this beautiful admin panel.</p>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
    <link rel="stylesheet" href="{{ asset('datatables/css/jquery.dataTables.min.css') }}">
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>

    <script src="{{ asset('datatables/js/dataTables.min.js') }}"></script>
    <script src="{{ asset('datatables/js/dataTables.js') }}"></script>
@stop