@php 
    /** @var \App\Models\Department[] $departments */
    /** @var \App\Models\Position[] $positions */
@endphp
@extends('layouts.app')

@section('page-title', 'Add New Employee')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Employee Information</h5>
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label text-muted small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Position</label>
                        <select name="position_id" class="form-select" required>
                            @foreach($positions as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->position_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Probationary">Probationary</option>
                            <option value="Regular">Regular</option>
                        </select>
                    </div>
                </div>

                <!-- Hidden default department to prevent validation errors -->
                <input type="hidden" name="department_id" value="1">

                <div class="mt-5 d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5">Save Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
