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
            let selectedProducts = [];

            // DataTable initialization
            let table = $("#example1").DataTable({
                "responsive": false,
                "lengthChange": false,
                "scrollX": true,
                "searching": true,
                "autoWidth": false,
            });

            table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

            // Select all products
            $("#select_all").on("change", function() {
                let isChecked = this.checked;
                table.rows().nodes().to$().find(".product-checkbox").prop("checked", isChecked);
                updateSelectedProducts();
            });

            // Track individual checkbox changes
            $("#example1 tbody").on("change", ".product-checkbox", function() {
                updateSelectedProducts();
            });

            // Update the selected products list
            function updateSelectedProducts() {
                selectedProducts = [];

                $(".product-checkbox:checked").each(function() {
                    let productId = $(this).val();
                    let productName = $(this).closest("tr").find("td:eq(2)")
                .text(); 
                    let productType = $(this).closest("tr").find("td:eq(3)")
                .text(); 

                    selectedProducts.push({
                        id: productId,
                        name: productName,
                        type: productType
                    });
                });

                displayCartList();
            }

            function displayCartList() {
                $("#cartList").empty(); 

                selectedProducts.forEach(product => {
                    $("#cartList").append(`
                <li class="list-group-item">
                    ${product.name} (${product.type})
                </li>
            `);
                });

                if (selectedProducts.length > 0) {
                    $("#submitCartBtn").show();
                    $("#statusModal").modal("show");
                } else {
                    $("#submitCartBtn").hide();
                }
            }

            $("#addToCartBtn").on("click", function() {
                let selectedStatus = $("#statusSelect").val();
                selectedProducts.forEach(product => {
                    product.status =
                    selectedStatus; 
                });

                console.log("Products added to cart with status:", selectedStatus);
                $("#statusModal").modal("hide");
            });

            $("#submitCartBtn").on("click", function() {
                $.ajax({
                    url: "/submit-cart", 
                    type: "POST",
                    data: {
                        products: selectedProducts
                    },
                    success: function(response) {
                        alert("Cart submitted successfully!");
                        selectedProducts = []; 
                        $("#cartList").empty();
                        $("#submitCartBtn").hide();
                    },
                    error: function(error) {
                        alert("Error submitting the cart.");
                    }
                });
            });
        });
    </script>
@endpush

@section('container')

    <!-- Modal for status change -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Change Product Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="statusSelect">Select Status</label>
                        <select class="form-control" id="statusSelect">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="addToCartBtn">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <ul id="cartList" class="list-group mt-3">
        <!-- Cart items will be added here -->
    </ul>

    <!-- Cart Submit Button -->
    <div class="mt-3">
        <button type="button" class="btn btn-success" id="submitCartBtn" style="display: none;">Submit Cart</button>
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
                            <div class="card-header">
                                <h3 class="card-title">Available Products</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body ">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="select_all"></th>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td><input type="checkbox" class="product-checkbox"
                                                    value="{{ $product->id }}">
                                                </td>
                                                <td>{{ $product->code }}</td>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $product->product_category->name }}</td>
                                                <td class="text-capitalize">{{ $product->type }}</td>
                                                <td>
                                                    <div class="d-flex ">
                                                        <a href="{{ route('products.show', $product) }}"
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
                                            <th>Category</th>
                                            <th>Type</th>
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
        });
    </script>
@endpush
