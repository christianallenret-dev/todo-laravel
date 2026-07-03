
@extends('admin.layouts.app')

@section('title', 'Student Listings')

@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manage Students</h1>
                        <a href="{{ route('students.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-user-plus"></i> Add Student </a>
                    </div>


                    <!-- Content Row -->
                    <div class="row">

                        <table class="table">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Course</th>
                                <th scope="col">Year</th>
                                <th scope="col">Actions</th>
                            </tr>
                            @foreach ($students as $student)
                                <tr>
                                    <td scope="row">{{ $students->firstItem() + $loop->index }}</td>
                                    <td>
                                        @if ($student->status == 1)
                                            <span class="badge text-bg-success">Active</span>
                                        @else
                                            <span class="badge text-bg-warning">Inactive</span>
                                        @endif

                                        {{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}
                                        
                                    </td>
                                    <td>{{ $student->course }}</td>
                                    <td>{{ $student->year_level }}</td>
                                    <td>
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($students->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        <nav aria-label="Student pagination">
                            <ul class="pagination">
                                {{-- First Page --}}
                                <li class="page-item {{ $students->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $students->url(1) }}" aria-label="First">
                                        First
                                    </a>
                                </li>

                                {{-- Previous Page --}}
                                <li class="page-item {{ $students->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $students->previousPageUrl() }}" aria-label="Previous">
                                        &laquo; Prev
                                    </a>
                                </li>

                                {{-- Page Numbers --}}
                                @for ($i = 1; $i <= $students->lastPage(); $i++)
                                    <li class="page-item {{ $students->currentPage() == $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $students->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                {{-- Next Page --}}
                                <li class="page-item {{ $students->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $students->nextPageUrl() }}" aria-label="Next">
                                        Next &raquo;
                                    </a>
                                </li>

                                {{-- Last Page --}}
                                <li class="page-item {{ $students->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $students->url($students->lastPage()) }}" aria-label="Last">
                                        Last
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    @endif

                </div>
                <!-- /.container-fluid -->
@endsection

@push('scripts')
    <script>
        // SweetAlert delete confirmation
        document.querySelectorAll('.btn-delete').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                var form = this.closest('form');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This student record will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush

