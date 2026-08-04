@extends('adminlte::page')

@section('title', 'Admin Panel')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalQueries }}</h3>
                    <p>Total AI Queries</p>
                </div>
                <div class="icon">
                    <i class="fas fa-robot"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $blockedQueries }}</h3>
                    <p>Blocked Queries (Security)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ $totalCost }}</h3>
                    <p>Est. AI Cost</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">Recent Security Blocks (AST Parser)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Question</th>
                                <th>Generated SQL</th>
                                <th>Block Reason</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBlocked as $query)
                                <tr>
                                    <td>{{ $query->id }}</td>
                                    <td>{{ $query->user->name ?? 'Unknown' }}</td>
                                    <td>{{ Str::limit($query->question, 40) }}</td>
                                    <td><code>{{ Str::limit($query->generated_sql, 40) }}</code></td>
                                    <td class="text-danger">{{ $query->block_reason }}</td>
                                    <td>{{ $query->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No blocked queries found. Your system is safe!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
@stop

@section('css')
    {{-- Add extra stylesheets here --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> 
        console.log("Admin Panel Loaded."); 
        document.addEventListener("DOMContentLoaded", function() {
            var logoutBtns = document.querySelectorAll('.sidebar-logout-btn');
            logoutBtns.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var form = document.getElementById('logout-form');
                    if(form) form.submit();
                });
            });
        });
    </script>
@stop
