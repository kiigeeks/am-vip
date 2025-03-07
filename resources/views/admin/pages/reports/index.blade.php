@extends('admin.layouts.main')

@section('title', 'Reports')

@push('styles')
    <style>
        .admin-role button[type='submit'],
        .admin-role a.submitButton {
            display: inline-block;
        }
    </style>
@endpush

@section('container')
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
                        <li class="breadcrumb-item active" aria-current="page">{{ $menu }}</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper mt-2">
        <section class="content">
            <!-- Loader Modal -->
            <div class="modal fade" id="loadingModal" tabindex="-1" aria-labelledby="loadingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Generating PDF...</span>
                            </div>
                            <p class="mt-2">Generating PDF, please wait...</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-secondary">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Products</h3>
                            </div>
                            <form id="reportForm" action="{{ route('reports.products') }}" method="POST">
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <label for="type" class="form-label">Product Type</label>
                                            <select class="form-control" name="type" id="type">
                                                <option value="all">All</option>
                                                <option value="software">Software</option>
                                                <option value="hardware">Hardware</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <label for="office" class="form-label">Office</label>
                                            <select class="form-control" name="office" id="office">
                                                @if ($offices->count() > 1)
                                                    <option value="all">All Offices</option>
                                                @endif
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <label for="status" class="form-label">Product Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="all">All</option>
                                                <option value="available">Available</option>
                                                <option value="unavailable">Unavailable</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button type="submit" class="btn btn-warning"><i
                                            class="bi bi-filetype-pdf me-2"></i>Save as PDF</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-secondary">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Transactions</h3>
                            </div>
                            <form id="transactionReportForm" action="{{ route('reports.transactions') }}" method="POST">
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <label for="office" class="form-label">Office</label>
                                            <select class="form-control" name="office" id="office">
                                                @if ($offices->count() > 1)
                                                    <option value="all">All Offices</option>
                                                @endif
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-2">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="all">All</option>
                                                <option value="maintenance">Maintenance</option>
                                                <option value="borrowed">Borrowed</option>
                                                <option value="sold">Sold</option>
                                                <option value="damaged">Damaged</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-2">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" name="start_date"
                                                id="start_date">
                                        </div>

                                        <div class="col-md-3 mb-2">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input type="date" class="form-control" name="end_date" id="end_date">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button type="submit" class="btn btn-warning"><i
                                            class="bi bi-filetype-pdf me-2"></i>Save as PDF</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- /.content -->
    </div>
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get forms
            const reportForm = document.getElementById("reportForm");
            const transactionReportForm = document.getElementById("transactionReportForm");

            // Function to show loader modal
            function showLoaderModal() {
                let modal = new bootstrap.Modal(document.getElementById("loadingModal"), {
                    backdrop: 'static', // Prevent closing when clicking outside
                    keyboard: false // Disable closing with keyboard
                });
                modal.show();
            }

            function handleFormSubmit(event) {
                event.preventDefault(); // Prevent immediate submission
                showLoaderModal(); // Show loader modal

                setTimeout(() => {
                    event.target.submit(); // Submit form after showing loader
                }, 500);
            }

            // Attach event listeners
            if (reportForm) {
                reportForm.addEventListener("submit", handleFormSubmit);
            }
            if (transactionReportForm) {
                transactionReportForm.addEventListener("submit", handleFormSubmit);
            }
        });
    </script>
@endpush
