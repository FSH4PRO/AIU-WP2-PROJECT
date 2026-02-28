@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Employee</h4>
                    </div>

                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('hr.store') }}">
                            @csrf

                            <div class="row">

                                <!-- First Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>

                                <!-- Last Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>

                                <!-- Father Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Father Name</label>
                                    <input type="text" name="father_name" class="form-control">
                                </div>

                                <!-- Mother Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mother Name</label>
                                    <input type="text" name="mother_name" class="form-control">
                                </div>

                                <!-- Birthday -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Birthday</label>
                                    <input type="date" name="birthday" class="form-control">
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                    </select>
                                </div>

                                <!-- National Number -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">National Number</label>
                                    <input type="text" name="national_number" class="form-control">
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control">
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>

                                <!-- Address -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control">
                                </div>

                                <!-- Salary -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Salary</label>
                                    <input type="number" name="salary" class="form-control">
                                </div>

                                <!-- Department -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department</label>
                                    <select name="department_id" class="form-select">
                                        <option>Select Department</option>
                                        <option>HR</option>
                                        <option>Marketing</option>
                                        <option>Sales</option>
                                    </select>
                                </div>

                                <!-- Role -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role_id" class="form-select">
                                        <option>Select Role</option>
                                        <option>Manager</option>
                                        <option>Employee</option>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Employee Status</label>
                                    <select name="employee_status_id" class="form-select">
                                        <option>Active</option>
                                        <option>On Leave</option>
                                        <option>Resigned</option>
                                    </select>
                                </div>

                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <a href="{{ route('hr.dashboard') }}" class="btn btn-secondary">
                                    ⬅ Back
                                </a>

                                <button type="submit" class="btn btn-success">
                                    💾 Save Employee
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
