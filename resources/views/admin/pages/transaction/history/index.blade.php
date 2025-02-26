@extends('admin.layouts.main')

@section('title', 'Products')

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
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
                "order": [0, 'desc'],
            });

            table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')
        });
    </script>
@endpush

@section('container')
    <div class="app-content-header">
        <div class="container-fluid">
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
        </div>
    </div>
    <div class="content-wrapper mt-2">
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">List Datas</h3>
                            </div>
                            <div class="card-body ">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Code</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Returned Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td>{{ $transaction->created_at }}</td>
                                                <td>{{ $transaction->code }}</td>
                                                <td>{{ $transaction->due_date ?? '-' }}</td>
                                                <td>
                                                    @if ($transaction->status_transaction == 'pending')
                                                        <span class="badge d-inline-block text-center bg-warning text-dark rounded-pill text-uppercase py-2" style="min-width: 90px">Pending</span>
                                                    @elseif ($transaction->status_transaction == 'success')
                                                        <span class="badge d-inline-block text-center bg-success rounded-pill text-uppercase py-2" style="min-width: 90px">Success</span>
                                                    @elseif ($transaction->status_transaction == 'returned')
                                                        <span class="badge d-inline-block text-center bg-secondary rounded-pill text-uppercase py-2" style="min-width: 90px">Returned</span>
                                                    @else
                                                        <span class="badge d-inline-block text-center bg-danger rounded-pill text-uppercase py-2" style="min-width: 90px">Canceled</span>
                                                    @endif
                                                </td>
                                                <td>{{ $transaction->return_date ?? '-' }}</td>
                                                <td>
                                                    <div class="d-flex ">
                                                        <a href="" class="btn btn-primary mx-1" id="detail">
                                                            Detail</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Date</th>
                                            <th>Code</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Returned Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("select_all").addEventListener("change", function () {
                let checkboxes = document.querySelectorAll(".product-checkbox");
                checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            });
        });
    </script>
@endpush