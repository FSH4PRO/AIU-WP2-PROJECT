@extends('layouts.app')

@section('title', 'HR Dashboard')

@section('content')

<div class="container-fluid vh-100">

    <div class="row h-100">

        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white p-4">
            <h4 class="mb-4">HR Panel</h4>

            <ul class="nav flex-column">
                <li class="nav-item mb-3">
                    <a href="{{ route('hr.create') }}" class="nav-link text-white">
                        ➕ Add Employee
                    </a>
                </li>

                <li class="nav-item mb-3">
                    <a href="#" class="nav-link text-white">
                        🔍 Search Employees
                    </a>
                </li>

                <li class="nav-item mb-3">
                    <a href="#" class="nav-link text-white">
                        ⚙ Manage Departments
                    </a>
                </li>

                <li class="nav-item mt-5">
                    <a href="{{ route('login') }}" class="btn btn-outline-light w-100">
                        Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 bg-light p-5">

            <h2 class="mb-4">Welcome to HR Dashboard</h2>

            <div class="row">

                <!-- Card 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5>➕ Add Employee</h5>
                        <p class="text-muted">Insert new employee information</p>
                        <a href="{{ route('hr.create') }}" class="btn btn-primary">
                            Go
                        </a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5>🔍 Search Employees</h5>
                        <p class="text-muted">Search and filter employees</p>
                        <button class="btn btn-warning">
                            Go
                        </button>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm text-center p-4">
                        <h5>⚙ Departments</h5>
                        <p class="text-muted">Manage departments & roles</p>
                        <button class="btn btn-info">
                            Go
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection