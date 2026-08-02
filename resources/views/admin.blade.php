@extends('adminlte::page')

@section('title', 'Admin Panel')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Welcome to the CRM Admin Panel!</h3>
                </div>
                <div class="card-body">
                    <p>This panel is exclusively for users with the <b>ADMIN</b> role.</p>
                    <p>From here, you can manage Users, Roles, and oversee all Contacts.</p>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Add extra stylesheets here --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Admin Panel Loaded."); </script>
@stop
