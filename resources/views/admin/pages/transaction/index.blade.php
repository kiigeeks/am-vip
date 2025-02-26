@extends('admin.layouts.main')

@section('title', 'Transactions')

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
            });
            table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')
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
                            <div class="card-header d-flex justify-content-between align-items-center ">
                                <h3 class="card-title">Available Products</h3>
                                <div class="d-flex gap-2 " style="position: absolute; right: 10px;">
                                    <button class="btn btn-warning text-nowrap"><i
                                            class="bi bi-cart me-2"></i>Order</button>
                                    <div class="form-group position-relative">
                                        <select id="officeFilter" class="form-control pe-4"
                                            style="padding-inline-start: 35px">
                                            @foreach ($offices as $office)
                                                <option value="{{ $office->id }}"
                                                    {{ $selectedOffice == $office->id ? 'selected' : '' }}>
                                                    {{ $office->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="bi bi-funnel position-absolute"
                                            style="top: 50%; left: 10px; transform: translateY(-50%); font-size: 1.2rem; color: #6c757d;"></i>
                                    </div>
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
                                            <th>Category</th>
                                            <th>Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productTable">
                                        @include('admin.pages.transaction.partials.table', [
                                            'products' => $products,
                                        ])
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
            let selectAll = document.getElementById("select_all");
            let productTable = document.getElementById("productTable");
            let orderButton = document.querySelector(".btn-warning");

            let defaultOfficeId = officeFilter.value || "{{ $selectedOffice }}";

            officeFilter.value = defaultOfficeId;
            orderButton.setAttribute("data-office-id", defaultOfficeId);
            document.getElementById('officeFilter').addEventListener('change', function() {
                let officeId = this.value;
                fetch(`/transactions?office_id=${officeId}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        let table = $("#example1").DataTable();
                        table.destroy();

                        productTable.innerHTML = html;

                        $("#example1").DataTable({
                            "responsive": false,
                            "lengthChange": false,
                            "scrollX": true,
                            "searching": true,
                            "autoWidth": false,
                        });

                        selectAll.checked = false;
                        document.querySelector(".btn-warning").setAttribute("data-office-id", officeId);
                    })
                    .catch(error => console.error('Error:', error));
            });

            selectAll.addEventListener("change", function() {
                let table = $("#example1").DataTable();

                table.rows({
                    search: "applied"
                }).nodes().to$().find(".product-checkbox").prop("checked", this.checked);
            });


            productTable.addEventListener("change", function(event) {
                if (event.target.classList.contains("product-checkbox")) {
                    let table = $("#example1").DataTable();

                    let checkboxes = table.rows({
                        search: "applied"
                    }).nodes().to$().find(".product-checkbox");
                    let checkedBoxes = table.rows({
                        search: "applied"
                    }).nodes().to$().find(".product-checkbox:checked");

                    selectAll.checked = checkboxes.length === checkedBoxes.length;
                }
            });


            orderButton.addEventListener("click", function() {
                let officeId = document.querySelector(".btn-warning").getAttribute("data-office-id");

                let selectedProducts = [];
                document.querySelectorAll("#productTable .product-checkbox:checked").forEach(checkbox => {
                    let row = checkbox.closest("tr");
                    let productData = {
                        id: checkbox.value,
                        code: row.cells[1].innerText,
                        name: row.cells[2].innerText,
                        category: row.cells[3].innerText,
                        type: row.cells[4].innerText
                    };
                    selectedProducts.push(productData);
                });

                if (selectedProducts.length === 0) {
                    Swal.fire("Error!", "Silakan pilih setidaknya satu produk!", "error");
                    return;
                }

                Swal.fire({
                    title: "Konfirmasi Transaksi",
                    icon: "warning",
                    html: `
            <style>
                        .swal2-html-container {
                            text-align: center; 
                        }
                        .product-list {
                            background: #f8f9fa;
                            padding: 10px;
                            border-radius: 8px;
                            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
                            margin-bottom: 10px;
                            display: inline-block;
                            text-align: left;
                        }
                        .swal-label, .swal2-select, .swal2-input {
                            display: block;
                            margin: 10px auto; 
                            text-align: center;
                        }
                        #dueDateContainer {
                            margin-top: 15px;
                            padding: 10px;
                            text-align: center;
                        }
                        .swal2-select, .swal2-input {
                            width: 80%; /* Perkecil agar terlihat rapi */
                            max-width: 300px; /* Batasi lebar maksimal */
                        }
                    </style>

                    <p style="font-size: 16px; font-weight: 500;">Apakah Anda ingin membuat transaksi ini?</p>

                    <div class="product-list">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            ${selectedProducts.map(product => `<li>✅ ${product.code} - ${product.name} (${product.type})</li>`).join('')}
                        </ul>
                    </div>

                    <label for="transactionStatus" class="swal-label">Pilih Status:</label>
                    <select id="transactionStatus" class="swal2-select">
                        <option value="maintenance">Maintenance</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="sold">Sold</option>
                        <option value="damaged">Damaged</option>
                    </select>

                    <div id="dueDateContainer">
                        <label for="dueDate" class="swal-label">Pilih Tanggal Pengembalian:</label>
                        <input type="date" id="dueDate" class="swal2-input">
                    </div>

        `,
                    showCancelButton: true,
                    confirmButtonText: "Lanjutkan",
                    cancelButtonText: "Batal",
                    didOpen: () => {
                        let statusSelect = document.getElementById("transactionStatus");
                        let dueDateContainer = document.getElementById("dueDateContainer");

                        statusSelect.addEventListener("change", function() {
                            if (this.value === "maintenance" || this.value ===
                                "borrowed") {
                                dueDateContainer.style.display = "block";
                            } else {
                                dueDateContainer.style.display = "none";
                            }
                        });
                    },
                    preConfirm: () => {
                        let transactionStatus = document.getElementById("transactionStatus")
                            .value;
                        let dueDate = document.getElementById("dueDate").value;

                        if ((transactionStatus === "maintenance" || transactionStatus ===
                                "borrowed") && !dueDate) {
                            Swal.showValidationMessage("Silakan pilih tanggal pengembalian!");
                            return false;
                        }

                        return {
                            products: selectedProducts,
                            status: transactionStatus,
                            office_id: officeId,
                            due_date: dueDate
                        };
                    }
                }).then(result => {
                   
                    if (result.isConfirmed) {
                        // Prepare the query parameters
                        let queryParams = result.value.products.map(product =>
                            `product_id[]=${product.id}`).join('&');
                        let url =
                            `{{ route('transaction.confirmation') }}?${queryParams}&office_id=${result.value.office_id}&status=${result.value.status}`;
                        if (result.value.status === "maintenance" || result.value.status ===
                            "borrowed") {
                            url += `&due_date=${result.value.due_date}`;
                        }
                        // Redirect to the URL with status and selected products as query parameters
                        window.location.href = url;
                    }
                });
            });


            document.getElementById('officeFilter').addEventListener('change', function() {
                let officeId = this.value;
                fetch(`/transactions?office_id=${officeId}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        productTable.innerHTML = html;
                        selectAll.checked = false;
                        document.querySelector(".btn-warning").setAttribute("data-office-id", officeId);
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    </script>
@endpush
