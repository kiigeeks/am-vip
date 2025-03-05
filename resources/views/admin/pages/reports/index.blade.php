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

@push('scripts')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <!-- DataTables Buttons JS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <script>
        $(document).ready(function () {
            let table = $("#example1").DataTable({
                "responsive": false,
                "lengthChange": false,
                "scrollX": true,
                "searching": true,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')

            $("#select_all").on("change", function () {
                let isChecked = this.checked;

                table.rows().nodes().to$().find(".product-checkbox").prop("checked", isChecked);
            });

            $("#example1 tbody").on("change", ".product-checkbox", function () {
                if (!this.checked) {
                    $("#select_all").prop("checked", false);
                } else if ($("#example1 tbody .product-checkbox:checked").length === table.rows().nodes()
                    .length) {
                    $("#select_all").prop("checked", true);
                }
            });
        });
    </script>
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
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Products</h3>
                            </div>
                            <form id="reportForm" action="{{ route('reports.products') }}" method="POST">
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="type" class="form-label">Product Type</label>
                                            <select class="form-control" name="type" id="type">
                                                <option value="all">All</option>
                                                <option value="software">Software</option>
                                                <option value="hardware">Hardware</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="office" class="form-label">Office</label>
                                            <select class="form-control" name="office" id="office">
                                                @if($offices->count() > 1)
                                                    <option value="all">All Offices</option>
                                                @endif
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-4">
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
                                            class="bi bi-printer me-2"></i>Print</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Transactions</h3>
                            </div>
                            <form id="transactionReportForm" action="{{ route('reports.transactions') }}" method="POST">
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="office" class="form-label">Office</label>
                                            <select class="form-control" name="office" id="office">
                                                @if($offices->count() > 1)
                                                    <option value="all">All Offices</option>
                                                @endif
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="all">All</option>
                                                <option value="maintenance">Maintenance</option>
                                                <option value="borrowed">Borrowed</option>
                                                <option value="sold">Sold</option>
                                                <option value="damaged">Damaged</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" name="start_date" id="start_date">
                                        </div>

                                        <div class="col-md-3">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input type="date" class="form-control" name="end_date" id="end_date">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button type="submit" class="btn btn-warning"><i
                                        class="bi bi-printer me-2"></i>Print</button>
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

    </script>
@endpush