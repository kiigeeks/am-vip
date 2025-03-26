@extends('admin.layouts.main')

@section('title', 'Products')

@push('scripts')
    <!-- jQuery (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <style>
        .form-control {
            appearance: auto;
        }

        .qr-container svg {
            max-width: 80%;
            height: auto;
        }

        .gallery-photo:hover {
            transform: scale(0.95);
            transition: transform 0.3s ease-in-out;
        }

        @media (max-width: 425px) {
            .main-image {
                height: 25rem;
            }
        }

        @media (max-width: 991px) and (min-width: 426px) {
            .main-image {
                height: 40rem;
            }
        }

        @media (min-width: 992px) {
            .main-image {
                width: auto;
                height: 100%;
                object-fit: cover;
            }
        }

        .timeline-item {
            margin-right: 0px !important;
        }

        .timeline>div {
            margin-right: 0px !important;

        }

        .hover-underline:hover {
            text-decoration: underline !important;
        }
    </style>
@endpush


@section('container')
    <!-- Modal -->
    <div class="modal fade" id="addPhotoModal" tabindex="-1" aria-labelledby="addPhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!--begin::Header-->
                <div class="modal-header">
                    <h5 class="modal-title" id="addPhotoModalLabel">Add New Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!--end::Header-->

                <!--begin::Form-->
                <form action="{{ route('product_galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!--begin::Body-->
                    <input type="text" name="product_id" value="{{ $product->id }}" hidden>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required />
                        </div>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control" id="inputGroupFile02" name="photo" accept="image/*"
                                required />
                            <label class="input-group-text" for="inputGroupFile02">Upload</label>
                        </div>
                    </div>
                    <!--end::Body-->

                    <!--begin::Footer-->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Submit</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="viewPhotoModal" tabindex="-1" aria-labelledby="viewPhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPhotoModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body text-center">
                    <img id="modalPhoto" src="" class="img-fluid rounded" style="max-width: 80%; height: auto;"
                        alt="Photo Preview">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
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
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $menu }}</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->

    <div class="modal fade " id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <div class="modal-content ">
                <p id="productName" hidden>{{ $product->name }}</p>
                <p id="productCode" hidden>{{ $product->code }}</p>
                <div class="modal-header bg-light border-0 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold" id="qrModalLabel">
                        Product QR Code
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <div class="qr-container" id="qrCodeContainer">
                            {!! $qr !!}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-warning mx-auto" id="downloadQr">
                        <i class="me-2 bi bi-download "></i>Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid ">
        <div class=" app-content-header">
            <div class="d-flex align-items-center justify-content-between">
                <h3 class="mb-0">{{ old('name', $product->name) }}</h3>
                <a href="#" class="btn btn-success" style="width: auto;" data-bs-toggle="modal"
                    data-bs-target="#qrModal">
                    <i class="bi-qr-code fs-4"></i>
                </a>
            </div>
        </div>
        <!-- Details Section -->
        <div class="card card-secondary mb-5">
            <div class="card-header">
                <h3 class="card-title">Product's Data</h3>
            </div>
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body pt-4">
                    <div class="row">
                        <div class=" col-12 col-lg-4 d-flex justify-content-center align-items-center  ">
                            <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}"
                                class="gallery-photo img-fluid main-image object-fit-contain object-fit-lg-cover rounded-4"
                                data-photo="{{ asset('storage/' . $product->photo) }}" data-bs-toggle="modal"
                                data-bs-target="#viewPhotoModal">
                        </div>
                        <div class="col-12 col-lg-8">
                            @if ($product->status == 'maintenance' || $product->status == 'borrowed' || $product->status == 'in_use')
                                <div class="form-group mb-2">
                                    <label>Current User</label>
                                    <input type="text" class="form-control" placeholder="Current User"
                                        value="{{ $current_user }}" disabled>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="form-group mb-2">
                                        <label for="name">Name<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" placeholder="Name" required
                                            value="{{ old('name', $product->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="code">Code</label>
                                        <input type="text"
                                            class="form-control bg-secondary-subtle @error('code') is-invalid @enderror"
                                            id="code" name="code" placeholder="Code" required
                                            value="{{ old('code', $product->code) }}" readonly>

                                        @error('code')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="description">Description<span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            placeholder="Description" required>{{ old('description', $product->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="photo">Photo</label>
                                        <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                            id="photo" name="photo" accept="image/*">
                                        @error('photo')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="categorySelect">Select an Category:<span
                                                class="text-danger">*</span></label>
                                        <select class="form-control" id="categorySelect" name="category_id">
                                            <option disabled selected>Choose an category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="officeSelect">Select an Office:<span
                                                class="text-danger">*</span></label>
                                        <select class="form-control" id="officeSelect" name="office_id">
                                            <option disabled selected>Choose an office</option>
                                            @foreach ($offices as $office)
                                                <option value="{{ $office->id }}"
                                                    {{ old('office_id', $product->office_id) == $office->id ? 'selected' : '' }}>
                                                    {{ $office->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-2 mt-2">
                                        <label for="product_type">Type<span class="text-danger">*</span></label>
                                        <select class="form-control @error('product_type') is-invalid @enderror"
                                            id="product_type" name="product_type" required>
                                            <option value="">Choose Type</option>
                                            <option value="software"
                                                {{ old('product_type', $product->type) == 'software' ? 'selected' : '' }}>
                                                Software
                                            </option>
                                            <option value="hardware"
                                                {{ old('product_type', $product->type) == 'hardware' ? 'selected' : '' }}>
                                                Hardware
                                            </option>
                                        </select>
                                        @error('product_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="status">Status<span class="text-danger">*</span></label>
                                        <select class="form-control @error('status') is-invalid @enderror" id="status"
                                            name="status" disabled>
                                            <option value="">Choose a status</option>
                                            <option value="available"
                                                {{ old('status', $product->status) == 'available' ? 'selected' : '' }}>
                                                Tersedia</option>
                                            <option value="maintenance"
                                                {{ old('status', $product->status) == 'maintenance' ? 'selected' : '' }}>
                                                Perbaikan
                                            </option>
                                            <option value="borrowed"
                                                {{ old('status', $product->status) == 'borrowed' ? 'selected' : '' }}>
                                                Dipinjam
                                            </option>
                                            <option value="in_use"
                                                {{ old('status', $product->status) == 'in_use' ? 'selected' : '' }}>
                                                Digunakan
                                            </option>
                                            <option value="sold"
                                                {{ old('status', $product->status) == 'sold' ? 'selected' : '' }}>
                                                Terjual</option>
                                            <option value="damaged"
                                                {{ old('status', $product->status) == 'damaged' ? 'selected' : '' }}>
                                                Rusak
                                            </option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="is_active">Is Active<span class="text-danger">*</span></label>
                                        <select class="form-control @error('is_active') is-invalid @enderror"
                                            id="is_active" name="is_active" required
                                            {{ Auth::user()->role == 'employee' || $product->status == 'sold' || $product->status == 'damaged' ? 'disabled' : '' }}>
                                            <option value="">Choose status</option>
                                            <option value="1"
                                                {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>Yes
                                            </option>
                                            <option value="0"
                                                {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>No
                                            </option>
                                        </select>
                                        @error('is_active')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="form-group mb-2">
                                        <label for="merk">Merk</label>
                                        <input type="text" class="form-control @error('merk') is-invalid @enderror"
                                            id="merk" name="merk" placeholder="Merk"
                                            value="{{ old('merk', $product->specification->merk) }}">
                                        @error('merk')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="model">Model</label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror"
                                            id="model" name="model" placeholder="Model"
                                            value="{{ old('model', $product->specification->model) }}">
                                        @error('model')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="type">Type</label>
                                        <input type="text" class="form-control @error('type') is-invalid @enderror"
                                            id="type" name="type" placeholder="type"
                                            value="{{ old('type', $product->specification->type) }}">
                                        @error('type')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="serial_number">Serial Number</label>
                                        <input type="text"
                                            class="form-control @error('serial_number') is-invalid @enderror"
                                            id="serial_number" name="serial_number" placeholder="Serial Number"
                                            value="{{ old('serial_number', $product->specification->serial_number) }}">
                                        @error('serial_number')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="price">Price</label>
                                        <input type="number" class="form-control @error('price') is-invalid @enderror"
                                            id="price" name="price" placeholder="Price"
                                            value="{{ old('price', $product->specification->price) }}">
                                        @error('price')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label
                                            for="due_date">{{ $product->type == 'software' ? 'Due Date' : 'Maintenance Date' }}</label>
                                        <input type="date"
                                            class="form-control @error('due_date') is-invalid @enderror" id="due_date"
                                            name="due_date"
                                            value="{{ old('due_date', $product->specification->due_date) }}">
                                        @error('due_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="purchase_date">Purchase Date</label>
                                        <input type="date"
                                            class="form-control @error('purchase_date') is-invalid @enderror"
                                            id="purchase_date" name="purchase_date"
                                            value="{{ old('purchase_date', $product->specification->purchase_date) }}">
                                        @error('purchase_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="warranty_date">Warranty Date</label>
                                        <input type="date"
                                            class="form-control @error('warranty_date') is-invalid @enderror"
                                            id="warranty_date" name="warranty_date"
                                            value="{{ old('warranty_date', $product->specification->warranty_date) }}">
                                        @error('warranty_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="supplier_notes">Supplier Notes</label>
                                        <textarea class="form-control @error('supplier_notes') is-invalid @enderror" id="supplier_notes"
                                            name="supplier_notes" placeholder="Supplier Notes">{{ old('supplier_notes', $product->specification->supplier_notes) }}</textarea>
                                        @error('supplier_notes')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
                @if (Auth::user()->role != 'admin')
                    <div class="card-footer mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                @endif
            </form>
        </div>
        {{-- Gallery --}}

        <div class="card card-secondary mb-4">
            <div class="card-header d-flex justify-content-between">
                <h3 class="mb-0" style="width: fit-content;">Gallery</h3>
                <a href="#" class="btn btn-success submitButton" data-bs-toggle="modal"
                    data-bs-target="#addPhotoModal" style="position: absolute; right: 10px;">
                    <i class="bi bi-plus-lg me-2"></i>Add New
                </a>
            </div>
            @if ($product->product_galleries->count() > 0)
                <div class=" card-body">
                    <div class="d-flex flex-row overflow-auto gap-3 p-2" style="white-space: nowrap; max-width: 100%;">
                        @foreach ($product->product_galleries as $galleries)
                            <div class="d-flex flex-column align-items-center position-relative">
                                <img src="{{ asset('storage/' . $galleries->photo) }}"
                                    class="gallery-photo rounded-border"
                                    style="height: 200px; object-fit: cover; transition: transform 0.3s ease-in-out; cursor: pointer;"
                                    alt="{{ $galleries->name }}"
                                    data-photo="{{ asset('storage/' . $galleries->photo) }}" data-bs-toggle="modal"
                                    data-bs-target="#viewPhotoModal">

                                <!-- Tombol Hapus -->
                                <form action="{{ route('product_galleries.destroy', $galleries->id) }}" method="POST"
                                    class="delete-form mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm delete-button">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-4 rounded ">
                    <p class="text-muted mb-0">No photo available</p>
                </div>
            @endif
        </div>
        {{-- Timeline --}}
        <h3 class="mb-3">Timeline</h3>
        <div class="timeline">
            @php
                // Mengelompokkan transaksi berdasarkan tanggal (tanpa jam)
                $groupedTransactions = $transactions->groupBy(function ($transaction) {
                    return \Carbon\Carbon::parse($transaction['created_at'])->format('d M Y');
                });

                // Mapping warna status
                $statusMap = [
                    'available' => ['bi bi-check-circle', 'text-bg-success', 'text-success'],
                    'maintenance' => ['bi bi-wrench', 'text-bg-warning', 'text-warning'],
                    'borrowed' => ['bi bi-box-seam', 'text-bg-primary', 'text-primary'],
                    'sold' => ['bi bi-cart-check', 'text-bg-secondary', 'text-secondary'],
                    'damaged' => ['bi bi-exclamation-triangle', 'text-bg-danger', 'text-danger'],
                    'in_use' => ['bi bi-person-workspace', '', ''],
                ];
            @endphp
            @if ($groupedTransactions->count() > 0)
                @foreach ($groupedTransactions as $date => $transactionsByDate)
                    @php
                        $lastTransaction = $transactionsByDate->first();
                        $status = strtolower($lastTransaction['status']);
                        $dateColor = $statusMap[$status][1] ?? 'text-bg-secondary';
                    @endphp

                    @if ($status != 'in_use')
                        <div class="time-label"><span class="{{ $dateColor }}">{{ $date }}</span></div>
                    @else
                        <div class="time-label"><span style="background-color: #660ff1; color: white;">{{ $date }}</span></div>
                    @endif


                    @foreach ($transactionsByDate as $transaction)
                        @php
                            $time = \Carbon\Carbon::parse($transaction['created_at'])->format('H:i');
                            $status = strtolower($transaction['status']);
                            $icon = $statusMap[$status][0] ?? 'bi bi-info-circle';
                            $color = $statusMap[$status][1] ?? 'text-bg-secondary';
                            $textColor = $statusMap[$status][2] ?? 'text-secondary';
                        @endphp

                        {{-- Timeline Item --}}
                        <div>
                            @if ($status != 'in_use')
                                <i class="timeline-icon {{ $icon }} {{ $color }}"></i>
                            @else
                                <i class="timeline-icon bi bi-person-workspace"
                                    style="background-color: #660ff1; color: white;"></i>
                            @endif
                            <div class="timeline-item">
                                <span class="time"> <i class="bi bi-clock-fill"></i> {{ $time }} </span>
                                <h3 class="timeline-header">
                                    @if ($status == 'maintenance')
                                        <span class="{{ $textColor }} fw-bold">Perbaikan</span>
                                    @elseif ($status == 'borrowed')
                                        <span class="{{ $textColor }} fw-bold">Dipinjam</span>
                                    @elseif ($status == 'in_use')
                                        <span class="{{ $textColor }} fw-bold"
                                            style="color: #660ff1;">Digunakan</span>
                                    @elseif($status == 'sold')
                                        <span class="{{ $textColor }} fw-bold">Terjual</span>
                                    @elseif($status == 'damaged')
                                        <span class="{{ $textColor }} fw-bold">Rusak</span>
                                    @endif
                                    declared
                                    by
                                    {{ $transaction['approved_by'] }}
                                </h3>
                                @if ($transaction['handled_by'])
                                    <div class="timeline-body">
                                        Handled by: <strong>{{ $transaction['handled_by'] }}</strong>
                                    </div>
                                @endif
                                @if ($transaction['requested_by'])
                                    <div class="timeline-body">
                                        Requested by: <strong>{{ $transaction['requested_by'] }}</strong>
                                    </div>
                                @endif
                                @if ($transaction['returned_note'])
                                    <div class="timeline-body">
                                        Returned Note: {{ $transaction['returned_note'] }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endforeach
            @else
                <div class="bg-light p-4 rounded shadow-sm">
                    <p class="text-muted mb-0">No data available</p>
                </div>
            @endif

        </div>
        <a href={{ route('products.index') }} class="btn btn-danger ms-2">Back</a>
    </div>
    <!--end::App Main-->
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".gallery-photo").forEach(photo => {
                photo.addEventListener("click", function() {
                    let imageUrl = this.getAttribute("data-photo");
                    document.getElementById("modalPhoto").setAttribute("src", imageUrl);
                    let modalTitle = this.getAttribute("alt")
                    document.getElementById("viewPhotoModalLabel").textContent = modalTitle
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".delete-button").forEach(button => {
                button.addEventListener("click", function() {
                    Swal.fire({
                        title: "Apakah Anda yakin?",
                        text: "Foto ini akan dihapus secara permanen!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.closest(".delete-form").submit();
                        }
                    });
                });
            });
        });

        document.getElementById('downloadQr').addEventListener('click', function() {
            const svgElement = document.querySelector('#qrCodeContainer svg');
            const productName = document.getElementById('productName').innerText.trim();
            const productCode = document.getElementById('productCode').innerText.trim();

            if (!svgElement) {
                alert('QR Code tidak ditemukan!');
                return;
            }

            const qrSize = 500;
            const padding = 40;
            const textPadding = 60;
            const spacingBetweenTextAndQR = 60;
            const canvasSize = qrSize + padding * 2;
            const totalHeight = qrSize + textPadding + padding * 2 + spacingBetweenTextAndQR;

            const svgData = new XMLSerializer().serializeToString(svgElement);
            const svgBlob = new Blob([svgData], {
                type: 'image/svg+xml;charset=utf-8'
            });
            const svgUrl = URL.createObjectURL(svgBlob);

            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                canvas.width = canvasSize;
                canvas.height = totalHeight;
                const ctx = canvas.getContext('2d');

                ctx.fillStyle = 'white';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.fillStyle = 'black';
                ctx.font = 'bold 24px Arial';
                ctx.textAlign = 'center';
                ctx.fillText(productName, canvas.width / 2, padding + 30);

                ctx.font = '18px Arial';
                ctx.fillText(`Kode: ${productCode}`, canvas.width / 2, padding + 55);

                ctx.drawImage(img, padding, textPadding + spacingBetweenTextAndQR, qrSize, qrSize);

                const jpgUrl = canvas.toDataURL('image/jpeg', 1.0);

                const fileName = `${productName.replace(/\s+/g, '_')}_${productCode}.jpg`;

                const downloadLink = document.createElement('a');
                downloadLink.href = jpgUrl;
                downloadLink.download = fileName;
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);

                URL.revokeObjectURL(svgUrl);
            };
            img.src = svgUrl;
        });
    </script>
@endpush
