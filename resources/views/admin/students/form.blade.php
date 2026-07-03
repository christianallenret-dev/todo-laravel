
@extends('admin.layouts.app')

@section('title', isset($student) ? 'Edit Student' : 'Add New Student')

@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">{{ isset($student) ? 'Edit Student' : 'Add New Student' }}</h1>
                    </div>

                    <!-- Form Card -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas {{ isset($student) ? 'fa-edit' : 'fa-user-plus' }}"></i>
                                        Student Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form 
                                        action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}" 
                                        method="POST"
                                        id="studentForm">
                                        @csrf
                                        @if(isset($student))
                                            @method('PUT')
                                        @endif

                                        <div class="row">
                                            <!-- First Name -->
                                            <div class="col-md-4 mb-3">
                                                <label for="first_name" class="form-label font-weight-bold">First Name <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('first_name') is-invalid @enderror" 
                                                       id="first_name" 
                                                       name="first_name" 
                                                       value="{{ old('first_name', $student->first_name ?? '') }}"
                                                       placeholder="Enter first name">
                                                @error('first_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Middle Name -->
                                            <div class="col-md-4 mb-3">
                                                <label for="middle_name" class="form-label font-weight-bold">Middle Name</label>
                                                <input type="text" 
                                                       class="form-control @error('middle_name') is-invalid @enderror" 
                                                       id="middle_name" 
                                                       name="middle_name" 
                                                       value="{{ old('middle_name', $student->middle_name ?? '') }}"
                                                       placeholder="Enter middle name">
                                                @error('middle_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Last Name -->
                                            <div class="col-md-4 mb-3">
                                                <label for="last_name" class="form-label font-weight-bold">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('last_name') is-invalid @enderror" 
                                                       id="last_name" 
                                                       name="last_name" 
                                                       value="{{ old('last_name', $student->last_name ?? '') }}"
                                                       placeholder="Enter last name">
                                                @error('last_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Address -->
                                        <div class="mb-3">
                                            <label for="address" class="form-label font-weight-bold">Address <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      id="address" 
                                                      name="address" 
                                                      rows="2"
                                                      placeholder="Enter address">{{ old('address', $student->address ?? '') }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <!-- Course -->
                                            <div class="col-md-4 mb-3">
                                                <label for="course" class="form-label font-weight-bold">Course <span class="text-danger">*</span></label>
                                                <select class="form-control @error('course') is-invalid @enderror" 
                                                        id="course" 
                                                        name="course">
                                                    <option value="">-- Select Course --</option>
                                                    @php
                                                        $courses = ['BSIT', 'BSCS', 'BSIS'];
                                                        $selectedCourse = old('course', $student->course ?? '');
                                                    @endphp
                                                    @foreach($courses as $course)
                                                        <option value="{{ $course }}" {{ $selectedCourse === $course ? 'selected' : '' }}>
                                                            {{ $course }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('course')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Year Level -->
                                            <div class="col-md-4 mb-3">
                                                <label for="year_level" class="form-label font-weight-bold">Year Level <span class="text-danger">*</span></label>
                                                <select class="form-control @error('year_level') is-invalid @enderror" 
                                                        id="year_level" 
                                                        name="year_level">
                                                    <option value="">-- Select Year Level --</option>
                                                    @php
                                                        $yearLevels = ['1st', '2nd', '3rd', '4th'];
                                                        $selectedYear = old('year_level', $student->year_level ?? '');
                                                    @endphp
                                                    @foreach($yearLevels as $year)
                                                        <option value="{{ $year }}" {{ $selectedYear === $year ? 'selected' : '' }}>
                                                            {{ $year }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('year_level')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Status -->
                                            <div class="col-md-4 mb-3">
                                                <label for="status" class="form-label font-weight-bold">Status <span class="text-danger">*</span></label>
                                                <select class="form-control @error('status') is-invalid @enderror" 
                                                        id="status" 
                                                        name="status">
                                                    @php
                                                        $selectedStatus = old('status', isset($student) ? $student->status : '1');
                                                    @endphp
                                                    <option value="1" {{ $selectedStatus == '1' ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ $selectedStatus == '0' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <hr>

                                        <!-- Form Actions -->
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('admin.students') }}" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas {{ isset($student) ? 'fa-save' : 'fa-user-plus' }}"></i>
                                                {{ isset($student) ? 'Update Student' : 'Add Student' }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
@endsection
