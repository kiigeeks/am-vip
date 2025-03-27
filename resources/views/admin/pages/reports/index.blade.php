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
                                            <label for="type" class="form-label">Product Type<span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" name="type" id="type">
                                                <option value="all">All</option>
                                                <option value="software">Software</option>
                                                <option value="hardware">Hardware</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-2">
                                            <label for="office" class="form-label">Office<span
                                                    class="text-danger">*</span></label>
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
                                            <label for="status" class="form-label">Product Status<span
                                                    class="text-danger">*</span></label>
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
                                            <label for="office" class="form-label">Office<span
                                                    class="text-danger">*</span></label>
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
                                            <label for="status" class="form-label">Status<span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="all">All</option>
                                                <option value="maintenance">Perbaikan</option>
                                                <option value="borrowed">Dipinjam</option>
                                                <option value="sold">Terjual</option>
                                                <option value="damaged">Rusak</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-2">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" name="start_date" id="start_date">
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
        document.addEventListener("DOMContentLoaded", function () {
            const reportForm = document.getElementById("reportForm");
            const transactionReportForm = document.getElementById("transactionReportForm");
            const loadingModalElement = document.getElementById("loadingModal");
            let modalInstance = null;

            function showLoaderModal() {
                if (!modalInstance) {
                    modalInstance = new bootstrap.Modal(loadingModalElement, {
                        backdrop: 'static',
                        keyboard: false
                    });
                }
                modalInstance.show();
            }

            function hideLoaderModal() {
                if (modalInstance) {
                    try {
                        modalInstance.hide();
                    } catch (error) {
                        console.error("Failed to hide modal:", error);
                    }
                }
            }

            function getFormattedTimestamp() {
                const now = new Date();
                return now.toISOString().slice(0, 10).replace(/-/g, "_");
            }
            async function handleFormSubmit(event, reportType) {
                event.preventDefault();
                showLoaderModal();

                const form = event.target;
                const formData = new FormData(form);

                try {
                    console.log("Submitting form to:", form.action);

                    const response = await fetch(form.action, {
                        method: "POST",
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error(`Failed to generate PDF: ${response.statusText}`);
                    }

                    console.log("Response received, processing blob...");
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = `${reportType}_Report_${getFormattedTimestamp()}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error generating PDF",
                        text: "Please check your input and try again"
                    });
                } finally {
                    setTimeout(hideLoaderModal, 500);
                }
            }

            if (reportForm) {
                reportForm.addEventListener("submit", (event) => handleFormSubmit(event, "Products"));
            }
            if (transactionReportForm) {
                transactionReportForm.addEventListener("submit", (event) => handleFormSubmit(event,
                    "Transactions"));
            }
        });
    </script>
@endpush