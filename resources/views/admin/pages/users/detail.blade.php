@extends('admin.layouts.main')

@section('title', 'Users')

@push('scripts')
    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush


@push('styles')
    <style>
        .office-item {
            background: #f8f9fa;
            padding: 8px;
            margin: 4px 0;
            border-radius: 4px;
        }
    </style>
@endpush

@section('container')
    {{-- Modal --}}
    <div class="modal fade" id="addOfficeModal" tabindex="-1" role="dialog" aria-labelledby="addOfficeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between">
                    <h5 class="modal-title" id="addOfficeModalLabel">Add Office</h5>
                    <button type="button" class="close btn btn-link p-0 " data-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg text-secondary "></i>
                    </button>

                </div>
                <form action="{{ route('user_office.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input name="user_id" type="text" value="{{ $user->id }}" hidden>
                        <label for="officeSelect">Select an Office:</label>
                        <select class="form-control" id="officeSelect" name="office_id">
                            <option disabled selected>Choose an office</option>
                            @php
                                $userOffices = $user->user_offices()->pluck('office_id')->toArray();
                            @endphp
                            @foreach ($offices as $office)
                                @if (!in_array($office->id, $userOffices))
                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">{{ $menu }}</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $menu }}</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid ">
            <div class="row mb-4">
                <div class="col-12">
                    <!-- general form elements -->
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">{{ $menu }}</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="fullname">Fullname<span class="text-danger">*</span></label>
                                            <input type="text"
                                                class="form-control @error('fullname') is-invalid @enderror" id="fullname"
                                                name="fullname" placeholder="Fullname" required
                                                value="{{ old('fullname', $user->fullname) }}"
                                                @if (Auth::user()->role == 'manager' && $user->id != Auth::user()->id && $user->role == 'manager') disabled @endif>
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" placeholder="Email" required
                                                value="{{ old('email', $user->email) }}"
                                                @if (Auth::user()->role == 'manager' && $user->id != Auth::user()->id && $user->role == 'manager') disabled @endif>
                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="password">New Password</label>
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror" id="password"
                                                name="password" placeholder="Password" value="{{ old('password') }}"
                                                @if (Auth::user()->role == 'manager' && $user->id != Auth::user()->id && $user->role == 'manager') disabled @endif>
                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="role">Role<span class="text-danger">*</span></label>
                                            <select class="form-control @error('role') is-invalid @enderror" id="role"
                                                name="role" required @if (Auth::user()->role == 'manager' && $user->id != Auth::user()->id && $user->role == 'manager') disabled @endif>
                                                <option disabled>Choose a role</option>
                                                @if ($user->role == 'superadmin')
                                                    <option value="superadmin" selected>Super Admin</option>
                                                @else
                                                    @if (Auth::user()->role == 'superadmin')
                                                        <option value="admin"
                                                            {{ old('role') == 'admin' ? 'selected' : '' }}>Admin
                                                        </option>
                                                    @endif
                                                    <option value="manager"
                                                        {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                                                        Manager</option>
                                                    <option value="employee"
                                                        {{ old('role', $user->role) == 'employee' ? 'selected' : '' }}>
                                                        Employee</option>
                                                @endif
                                            </select>
                                            @error('role')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="is_active">Status<span class="text-danger">*</span></label>
                                            <select class="form-control @error('is_active') is-invalid @enderror"
                                                id="is_active" name="is_active" required
                                                @if (Auth::user()->role == 'manager' && $user->id != Auth::user()->id && $user->role == 'manager') disabled @endif>
                                                <option disabled>Choose a status</option>
                                                <option value="1"
                                                    {{ old('is_active', $user->is_active) == '1' ? 'selected' : '' }}>
                                                    Active
                                                </option>
                                                <option value="0"
                                                    {{ old('is_active', $user->is_active) == '0' ? 'selected' : '' }}>
                                                    Inactive
                                                </option>
                                            </select>
                                            @error('is_active')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                @if (Auth::user()->role == 'superadmin' ||
                                        (Auth::user()->role == 'manager' && ($user->role == 'employee' || $user->role == 'admin')) ||
                                        $user->id == Auth::user()->id)
                                    <button type="submit" class="btn btn-primary">Update</button>
                                @endif
                                <a href={{ route('users.index') }} class="btn btn-danger">Back</a>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
                <!--/.col (bottom) -->
            </div>

            {{-- Office --}}
            <div class="row">
                <div class="col-12">
                    <div class="card card-secondary shadow-sm rounded">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Detail User's Office</h3>
                            @if (Auth::user()->role == 'superadmin' || Auth::user()->role == 'manager')
                                <button class="btn btn-success" style="position: absolute; right: 10px;"
                                    data-toggle="modal" data-target="#addOfficeModal">
                                    <i class="bi bi-plus-lg me-2"></i>Add New
                                </button>
                            @endif
                        </div>
                        <div class="card-body">
                            @foreach ($user->user_offices as $user_office)
                                <div
                                    class="d-flex align-items-center justify-content-between border rounded shadow-sm  p-2 mb-2" style="min-height: 60px;">
                                    <div class="d-flex align-items-center" style="max-width: 70%">
                                        <span class="font-weight-medium"
                                            class="mb-0">{{ $user_office->office->name }}</span>
                                    </div>
                                    @if (
                                        (Auth::user()->role === 'superadmin' && $user->role !== 'admin' && $user->role !== 'superadmin') ||
                                            (Auth::user()->role == 'manager' &&
                                                $user->role == 'employee' &&
                                                $offices->contains('id', $user_office->office_id)))
                                        <form action="{{ route('user_office.destroy', $user_office->id) }}"
                                            method="POST" class="delete-office-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-md  delete-office-btn">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".delete-office-btn").forEach(button => {
                button.addEventListener("click", function() {
                    let form = this.closest(".delete-office-form");

                    Swal.fire({
                        title: "Apakah Anda yakin?",
                        text: "Data ini akan dihapus secara permanen!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus!",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
