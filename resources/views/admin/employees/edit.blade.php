@php 
    /** @var \App\Models\Employee $employee */ 
    /** @var \App\Models\Position[] $positions */
@endphp
@extends('layouts.app')

@section('page-title', 'Edit Employee')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Edit Information: {{ $employee->first_name }} {{ $employee->last_name }}</h5>
            <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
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
                    <div class="col-md-12">
                        <label class="form-label text-muted small fw-bold">Profile Picture</label>
                        <div class="d-flex align-items-center gap-3 mt-1">
                            @if($employee->photo)
                                <img src="{{ asset('storage/' . $employee->photo) }}" class="rounded-circle border shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 80px; height: 80px;">
                                    <i class="bi bi-person text-muted fs-2"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Upload a new photo to change. Recommended: Square, max 2MB.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden department_id removed -->

                <div class="mt-5 d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5">Update Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
