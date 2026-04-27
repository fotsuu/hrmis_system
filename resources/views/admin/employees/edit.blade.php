@php 
    /** @var \App\Models\Employee $employee */ 
    /** @var \App\Models\Department[] $departments */
    /** @var \App\Models\Position[] $positions */
@endphp
@extends('layouts.app')

@section('page-title', 'Edit Employee')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Edit Information: {{ $employee->first_name }} {{ $employee->last_name }}</h5>
            <form action="{{ route('employees.update', $employee) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="{{ $employee->first_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="{{ $employee->last_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="Male" {{ $employee->gender == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $employee->gender == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control" value="{{ $employee->birthdate }}" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-muted small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Position</label>
                        <select name="position_id" class="form-select" required>
                            @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ $employee->position_id == $pos->id ? 'selected' : '' }}>{{ $pos->position_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Probationary" {{ $employee->status == 'Probationary' ? 'selected' : '' }}>Probationary</option>
                            <option value="Regular" {{ $employee->status == 'Regular' ? 'selected' : '' }}>Regular</option>
                        </select>
                    </div>
                </div>

                <!-- Hidden default department to prevent validation errors -->
                <input type="hidden" name="department_id" value="{{ $employee->department_id ?? 1 }}">

                <div class="mt-5 d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5">Update Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
