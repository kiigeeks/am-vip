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
        $(document).ready(function() {
            let table = $("#example1").DataTable({
                "responsive": false,
                "lengthChange": false,
                "scrollX": true,
                "searching": true,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')

            $("#select_all").on("change", function() {
                let isChecked = this.checked;

                table.rows().nodes().to$().find(".product-checkbox").prop("checked", isChecked);
            });

            $("#example1 tbody").on("change", ".product-checkbox", function() {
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
                            <!-- card header -->
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">List Datas</h3>
                                <div class="d-flex gap-2" style="position: absolute; right:10px;">
                                    <button class="btn btn-warning" id="printQr"><i
                                            class="bi bi-printer-fill me-2"></i>Print QR</button>
                                    <a href="{{ route('products.create') }}" class="btn btn-success submitButton"><i class="bi bi-plus-lg me-2"></i>Add New</a>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body ">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="select_all"></th>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>Office</th>
                                            <th>Availability</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td><input type="checkbox" class="product-checkbox"
                                                        value="{{ $product->code }}">
                                                </td>
                                                <td>{{ $product->code }}</td>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $product->office->name }}</td>
                                                <td>
                                                    @if ($product->is_active == true)
                                                        <span class="badge d-inline-block text-center text-bg-success rounded-pill py-2" style="min-width: 90px">ACTIVE</span>
                                                    @else
                                                        <span class="badge d-inline-block text-center text-bg-danger rounded-pill py-2" style="min-width: 90px">INACTIVE</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($product->status == 'available')
                                                        <span
                                                            class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2" style="min-width: 90px">Tersedia</span>
                                                    @elseif ($product->status == 'maintenance')
                                                        <span
                                                            class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2" style="min-width: 90px">Perbaikan</span>
                                                    @elseif ($product->status == 'borrowed')
                                                        <span
                                                            class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2" style="min-width: 90px">Dipinjam</span>
                                                    @elseif ($product->status == 'in_use')
                                                        <span
                                                            class="badge d-inline-block text-center rounded-pill text-uppercase py-2" style="min-width: 90px;background-color: #660ff1; color: white;">Digunakan</span>        
                                                    @elseif($product->status == 'sold')
                                                        <span
                                                            class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2" style="min-width: 90px">Terjual</span>
                                                    @elseif($product->status == 'damaged')
                                                        <span
                                                            class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2" style="min-width: 90px">Rusak</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex ">
                                                        <a href="{{ route('products.show', encode_id($product->id)) }}"
                                                            class="btn btn-primary mx-1" id="detail">
                                                            Detail</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th></th>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>Office</th>
                                            <th>Availability</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("select_all").addEventListener("change", function() {
                let checkboxes = document.querySelectorAll(".product-checkbox");
                checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            });

            document.getElementById("printQr").addEventListener("click", function() {
                let selectedProducts = [];
                document.querySelectorAll(".product-checkbox:checked").forEach(checkbox => {
                    selectedProducts.push(checkbox.value);
                });

                if (selectedProducts.length === 0) {
                    Swal.fire("Error", "Please select at least one product to print QR codes.", "error");
                    return;
                }

                window.open("/print-qr?products=" + selectedProducts.join(","), "_blank");
            });
        });
    </script>
@endpush
