@extends('admin.layouts.main')

@section('title', 'Dashboard')

@push('scripts')
    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush

@push('styles')
    <style>
        @media (max-width: 576px) {
            .responsive-padding {
                padding-left: 0 !important;
            }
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
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                @if (Auth::user()->role != 'employee')
                    <div class="col-lg-3 col-6">
                        <!--begin::Small Box Widget 2-->
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3>{{ $users }}</h3>
                                <p>Users</p>
                            </div>
                            <i class="bi bi-people-fill small-box-icon"></i>
                            <a href="{{ route('users.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                More info <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                        <!--end::Small Box Widget 2-->
                    </div>
                @endif
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-lg-3 col-6">
                    <!--begin::Small Box Widget 1-->
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3>{{ $products }}</h3>
                            <p>Products</p>
                        </div>
                        <i class="bi bi-box-fill small-box-icon"></i>
                        <a href="{{ route('products.index') }}"
                            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            More info <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                    <!--end::Small Box Widget 1-->
                </div>
                <!--end::Col-->
                @if (Auth::user()->role != 'employee')
                    <div class="col-lg-3 col-6">
                        <!--begin::Small Box Widget 3-->
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3>{{ $offices }}</h3>
                                <p>Offices</p>
                            </div>
                            <i class="bi bi-building-fill small-box-icon"></i>
                            <a href="{{ route('offices.index') }}"
                                class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                                More info <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                        <!--end::Small Box Widget 3-->
                    </div>
                @endif
                <!--end::Col-->
            </div>
            <!--end::Row-->
            <div class="card mb-2">
                <div class="card-header">
                    <h3 class="card-title ">Expiring Products</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                </div>
                @if ($expiring_products->count() > 0)
                    <!-- /.card-header -->
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table m-0">
                                <thead style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th class="text-nowrap" style="min-width: 110px">Due Date</th>
                                        <th class="text-nowrap" style="min-width: 110px">Code</th>
                                        <th class="text-nowrap" style="min-width: 110px">Name</th>
                                        <th class="text-nowrap" style="min-width: 110px">Office</th>
                                        <th class="text-nowrap" style="min-width: 110px">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expiring_products as $product)
                                        <tr>
                                            <td>{{ $product->specification->due_date }}</td>
                                            <td>
                                                <a href="{{ route('products.show', encode_id($product->id)) }}"
                                                    class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">{{ $product->code }}</a>
                                            </td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->office->name }}</td>
                                            <td>
                                                @if ($product->status == 'available')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Tersedia</span>
                                                @elseif ($product->status == 'maintenance')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Perbaikan</span>
                                                @elseif ($product->status == 'borrowed')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Dipinjam</span>
                                                @elseif ($product->status == 'in_use')
                                                    <span
                                                        class="badge d-inline-block text-center text-white rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px; background-color: #660ff1;">Digunakan</span>
                                                @elseif($product->status == 'sold')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Terjual</span>
                                                @elseif($product->status == 'damaged')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Rusak</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <!-- /.card-body -->
                @else
                    <div class="card-body items-center">
                        <p class="text-center">No data available</p>
                    </div>
                @endif
                <div class="card-footer clearfix">
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary float-end">
                        View All Products
                    </a>
                </div>
                <!-- /.card-footer -->
            </div>
            <div class="card mb-2">
                <div class="card-header">
                    <h3 class="card-title">Product Maintenance Reminder</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                </div>
                @if ($reminder_maintenance_products->count() > 0)
                    <!-- /.card-header -->
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table m-0">
                                <thead style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th class="text-nowrap" style="min-width: 110px">Due Date</th>
                                        <th class="text-nowrap" style="min-width: 110px">Code</th>
                                        <th class="text-nowrap" style="min-width: 110px">Name</th>
                                        <th class="text-nowrap" style="min-width: 110px">Office</th>
                                        <th class="text-nowrap" style="min-width: 110px">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reminder_maintenance_products as $product)
                                        <tr>
                                            <td>{{ $product->specification->due_date }}</td>
                                            <td>
                                                <a href="{{ route('products.show', encode_id($product->id)) }}"
                                                    class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">{{ $product->code }}</a>
                                            </td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->office->name }}</td>
                                            <td>
                                                @if ($product->status == 'available')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Tersedia</span>
                                                @elseif ($product->status == 'maintenance')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Perbaikan</span>
                                                @elseif ($product->status == 'borrowed')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Dipinjam</span>
                                                @elseif ($product->status == 'in_use')
                                                    <span
                                                        class="badge d-inline-block text-center text-white rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px; background-color: #660ff1;">Digunakan</span>
                                                @elseif($product->status == 'sold')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Terjual</span>
                                                @elseif($product->status == 'damaged')
                                                    <span
                                                        class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                                                        style="min-width: 90px">Rusak</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <!-- /.card-body -->
                @else
                    <div class="card-body items-center">
                        <p class="text-center">No data available</p>
                    </div>
                @endif
                <div class="card-footer clearfix">
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary float-end">
                        View All Products
                    </a>
                </div>
                <!-- /.card-footer -->
            </div>
            @if (Auth::user()->role != 'employee')
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8 h-100">
                            <div class="row card mb-2">
                                <div class="card-header">
                                    <h3 class="card-title ">Transactions Awaiting Approval</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                @if ($transactions->count() > 0)
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table m-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-nowrap" style="min-width: 110px">Date</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Code</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Requested By</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($transactions as $transaction)
                                                        <tr>
                                                            <td>{{ $transaction->created_at }}</td>
                                                            <td>
                                                                <a href="{{ route('transaction_approval.show', encode_id($transaction->id)) }}"
                                                                    class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">{{ $transaction->code }}</a>
                                                            </td>
                                                            <td>{{ $transaction->requested_by }}</td>
                                                            <td>
                                                                @if ($transaction->status == 'available')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Tersedia</span>
                                                                @elseif ($transaction->status == 'maintenance')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Perbaikan</span>
                                                                @elseif ($transaction->status == 'borrowed')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Dipinjam</span>
                                                                @elseif ($transaction->status == 'in_use')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-white rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px; background-color: #660ff1;">Digunakan</span>
                                                                @elseif($transaction->status == 'sold')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Terjual</span>
                                                                @elseif($transaction->status == 'damaged')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Rusak</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    <div class="card-body items-center">
                                        <p class="text-center">No data available</p>
                                    </div>
                                @endif
                                <div class="card-footer clearfix">
                                    <a href="{{ route('transaction_approval.index') }}"
                                        class="btn btn-sm btn-secondary float-end">
                                        View All Pending Transactions
                                    </a>
                                </div>
                            </div>
                            <div class="row card mb-2">
                                <div class="card-header">
                                    <h3 class="card-title ">Overdue Transactions</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                @if ($overdue_transactions->count() > 0)
                                    <!-- /.card-header -->
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table m-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-nowrap" style="min-width: 110px">Due Date</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Code</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Requested By</th>
                                                        <th class="text-nowrap" style="min-width: 110px">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($overdue_transactions as $transaction)
                                                        <tr>
                                                            <td>{{ $transaction->due_date }}</td>
                                                            <td>
                                                                <a href="{{ route('transactions.show', encode_id($transaction->id)) }}"
                                                                    class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">{{ $transaction->code }}</a>
                                                            </td>
                                                            <td>{{ $transaction->reqested_by }}</td>
                                                            <td>
                                                                @if ($transaction->status == 'available')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Tersedia</span>
                                                                @elseif ($transaction->status == 'maintenance')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Perbaikan</span>
                                                                @elseif ($transaction->status == 'borrowed')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Dipinjam</span>
                                                                @elseif ($transaction->status == 'in_use')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-white rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px; background-color: #660ff1;">Digunakan</span>
                                                                @elseif($transaction->status == 'sold')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Terjual</span>
                                                                @elseif($transaction->status == 'damaged')
                                                                    <span
                                                                        class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                                                                        style="min-width: 90px">Rusak</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    <div class="card-body items-center">
                                        <p class="text-center">No data available</p>
                                    </div>
                                @endif
                                <div class="card-footer clearfix">
                                    <a href="{{ route('transaction_in_progress.index') }}"
                                        class="btn btn-sm btn-secondary float-end">
                                        View All Overdue Transactions
                                    </a>
                                </div>
                                <!-- /.card-footer -->
                            </div>
                        </div>
                        <div class="col-md-4 responsive-padding d-flex flex-grow" style="padding-right: 0;">
                            <div class="card h-100 w-100">
                                <div class="card-header">
                                    <h3 class="card-title " style="max-width: 80%;">Transactions In-Progress</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="pie-chart-container h-100 d-flex align-items-center w-100">
                                    <div id="pie-chart" class="h-100 w-100 d-flex align-items-center w-100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".table-responsive").forEach(container => {
                const table = container.querySelector("table");
                const rowCount = 6;
                if (table) {
                    const rowHeight = table.querySelector("tr")?.offsetHeight ||
                        40;
                    container.style.maxHeight = `${rowHeight * rowCount + 10}px`;
                }
            });


            const counts = {
                not_yet_due: @json($transactions_not_yet_overdue),
                due_today: @json($transactions_due_today),
                overdue: @json($transactions_overdue),
            };

            const seriesData = [counts.not_yet_due, counts.due_today, counts.overdue];

            if (seriesData.every(val => val === 0)) {
                document.querySelector('.pie-chart-container').innerHTML =
                    '<div class="card-body items-center"><p class="text-center">No data available</p></div>';
            } else {
                const pie_chart_options = {
                    series: seriesData,
                    chart: {
                        type: 'donut',
                    },
                    labels: ['Not Yet Due', 'Due Today', 'Overdue'],
                    colors: ['#28a745', '#ffc107', '#dc3545'],
                    dataLabels: {
                        enabled: false,
                    },
                    legend: {
                        position: 'bottom',
                        horizontalAlign: 'center',
                    },

                };

                const pie_chart = new ApexCharts(document.querySelector('#pie-chart'), pie_chart_options);
                pie_chart.render();
            }
        });
    </script>
@endpush
