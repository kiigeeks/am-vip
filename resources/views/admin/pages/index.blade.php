@extends('admin.layouts.main')

@section('title', 'Dashboard')

@push('scripts')
    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                @if(Auth::user()->role != 'employee')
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
                @if(Auth::user()->role != 'employee')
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
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Products Report</h5>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <!--begin::Row-->
                            <div class="row">
                                <!-- /.col -->
                                <div class="col-md-4">
                                    <div class="progress-group">
                                        Available
                                        <span class="float-end"><b>{{ $available }}</b>/{{ $products }}</span>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar text-bg-success"
                                                style="width: {{ $available / $products * 100 }}%"></div>
                                        </div>
                                    </div>
                                    <!-- /.progress-group -->
                                    <div class="progress-group">
                                        Borrowed
                                        <span class="float-end"><b>{{ $borrowed }}</b>/{{ $products }}</span>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar text-bg-info"
                                                style="width: {{ $borrowed / $products * 100 }}%"></div>
                                        </div>
                                    </div>
                                    <!-- /.progress-group -->
                                    <div class="progress-group">
                                        Maintenence
                                        <span class="float-end"><b>{{ $maintenance }}</b>/{{ $products }}</span>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar text-bg-warning"
                                                style="width: {{ $maintenance / $products * 100 }}%"></div>
                                        </div>
                                    </div>
                                    <!-- /.progress-group -->
                                    <div class="progress-group">
                                        <span class="progress-text">Sold</span>
                                        <span class="float-end"><b>{{ $sold }}</b>/{{ $products }}</span>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar text-bg-secondary"
                                                style="width: {{ $sold / $products * 100 }}%"></div>
                                        </div>
                                    </div>
                                    <!-- /.progress-group -->
                                    <div class="progress-group">
                                        Damaged
                                        <span class="float-end"><b>{{ $damaged }}</b>/{{ $products }}</span>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar text-bg-danger"
                                                style="width: {{ $damaged / $products * 100 }}%"></div>
                                        </div>
                                    </div>
                                    <!-- /.progress-group -->
                                </div>
                                <!-- /.col -->
                                <div class="col-md-8">
                                    <div class="card-body p-0">
                                        <p class="px-2">Recently Added Products</p>
                                        <div class="px-2">
                                            @foreach ($newest_products as $product)
                                            <div class="d-flex border-top py-2 px-1">
                                                <div class="col-12">
                                                    <a href="{{ route('products.show', $product) }}" class="fw-bold">
                                                        {{ $product->name }}
                                                    </a>
                                                    <div class="text-truncate">{{ $product->description }}</div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Row-->
                        </div>
                        <!-- ./card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
@endsection