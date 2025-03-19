@extends('public.layouts.main')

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
    </style>
@endpush

@section('container')
    <div class="container-fluid">
        <div class="layout-fixed sidebar-expand-lg bg-body-tertiary">
            <div class="app-wrapper">
                <main class="app-main gy-4">
                    {{-- Spec --}}
                    <div class="app-content-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="mb-0">{{ old('name', $product->name) }}</h3>
                        </div>
                    </div>
                    <div class="app-content  ">

                        <!-- Details Section -->
                        <div class="card card-secondary">
                            <div class="card-header">
                                <h3 class="card-title">Product's Data</h3>
                            </div>
                            <form>
                                @csrf
                                <div class="card-body pt-4">
                                    <div class="row mb-2">
                                        <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">
                                            <img src="{{ asset('storage/' . $product->photo) }}" alt="Product Image"
                                                class="rounded-5 img-fluid main-image ">
                                        </div>
                                        <div class="col-12 col-lg-4 ">
                                            <div class="form-group mb-2">
                                                <label for="name">Name</label>
                                                <input type="text"
                                                    class="form-control @error('name') is-invalid @enderror" id="name"
                                                    name="name" placeholder="Name" required
                                                    value="{{ old('name', $product->name) }}" disabled>
                                                @error('name')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="code">Code</label>
                                                <input type="text"
                                                    class="form-control @error('code') is-invalid @enderror" id="code"
                                                    name="code" placeholder="Code" required
                                                    value="{{ old('code', $product->code) }}" disabled>
                                                @error('code')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="description">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                    placeholder="Description" required disabled>{{ old('description', $product->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="category">Category</label>
                                                <select class="form-control" id="categorySelect" name="category_id"
                                                    disabled>
                                                    <option disabled selected>Choose an category</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="office">Office</label>
                                                <select class="form-control" id="officeSelect" name="office_id" disabled>
                                                    <option disabled selected>Choose an office</option>
                                                    @foreach ($offices as $office)
                                                        <option value="{{ $office->id }}"
                                                            {{ old('office_id', $product->office_id) == $office->id ? 'selected' : '' }}>
                                                            {{ $office->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('office')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2 mb-2 mt-2">
                                                <label for="product_type">Type</label>
                                                <select class="form-control @error('product_type') is-invalid @enderror"
                                                    id="product_type" name="product_type" disabled>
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
                                                <label for="status">Status</label>
                                                <select class="form-control @error('status') is-invalid @enderror"
                                                    id="status" name="status" required disabled>
                                                    <option value="">Choose a status</option>
                                                    <option value="available"
                                                        {{ old('status', $product->status) == 'available' ? 'selected' : '' }}>
                                                        Available</option>
                                                    <option value="maintenance"
                                                        {{ old('status', $product->status) == 'maintenance' ? 'selected' : '' }}>
                                                        Maintenance
                                                    </option>
                                                    <option value="borrowed"
                                                        {{ old('status', $product->status) == 'borrowed' ? 'selected' : '' }}>
                                                        Borrowed
                                                    </option>
                                                    <option value="sold"
                                                        {{ old('status', $product->status) == 'sold' ? 'selected' : '' }}>
                                                        Sold</option>
                                                    <option value="damaged"
                                                        {{ old('status', $product->status) == 'damaged' ? 'selected' : '' }}>
                                                        Damaged
                                                    </option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="is_active">Is Active</label>
                                                <select class="form-control @error('is_active') is-invalid @enderror"
                                                    id="is_active" name="is_active" required disabled>
                                                    <option value="">Choose status</option>
                                                    <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>
                                                        Yes
                                                    </option>
                                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>
                                                        No
                                                    </option>
                                                </select>
                                                @error('is_active')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 ">
                                            <div class="form-group mb-2">
                                                <label for="merk">Merk</label>
                                                <input type="text"
                                                    class="form-control @error('merk') is-invalid @enderror"
                                                    id="merk" name="merk" placeholder="Merk" required
                                                    value="{{ old('merk', $product->specification->merk) }}" disabled>
                                                @error('merk')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-2">
                                                <label for="model">Model</label>
                                                <input type="text"
                                                    class="form-control @error('model') is-invalid @enderror"
                                                    id="model" name="model" placeholder="Model" required
                                                    value="{{ old('model', $product->specification->model) }}" disabled>
                                                @error('model')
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
                                                    required
                                                    value="{{ old('serial_number', $product->specification->serial_number) }}"
                                                    disabled>
                                                @error('serial_number')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="price">Price</label>
                                                <input type="number"
                                                    class="form-control @error('price') is-invalid @enderror"
                                                    id="price" name="price" placeholder="Price" required
                                                    value="{{ old('price', $product->specification->price) }}" disabled>
                                                @error('price')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="due_date">{{ $product->type == 'software' ? 'Due Date' : 'Maintenance Date' }}</label>
                                                <input type="date"
                                                    class="form-control @error('due_date') is-invalid @enderror"
                                                    id="due_date" name="due_date" required
                                                    value="{{ old('due_date', $product->specification->due_date) }}"
                                                    disabled>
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
                                                    id="purchase_date" name="purchase_date" required
                                                    value="{{ old('purchase_date', $product->specification->purchase_date) }}"
                                                    disabled>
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
                                                    id="warranty_date" name="warranty_date" required
                                                    value="{{ old('warranty_date', $product->specification->warranty_date) }}"
                                                    disabled>
                                                @error('warranty_date')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-2">
                                                <label for="supplier_note">Supplier Note</label>
                                                <textarea class="form-control @error('supplier_note') is-invalid @enderror" id="supplier_note" name="supplier_note"
                                                    placeholder="Supplier Note" required disabled>{{ old('supplier_note', $product->specification->supplier_note) }}</textarea>
                                                @error('supplier_note')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                            </form>
                        </div>
                    </div>
            </div>
        </div>
        {{-- Gallery --}}
        <div class="card card-secondary mb-4">
            <div class="card-header d-flex justify-content-between">
                <h3 class="mb-0" style="width: fit-content;">Gallery</h3>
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
        <!-- Modal -->
        <div class="modal fade" id="viewPhotoModal" tabindex="-1" aria-labelledby="viewPhotoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Header -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewPhotoModalLabel">Product Gallery</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body text-center">
                        <img id="modalPhoto" src="" class="img-fluid rounded"
                            style="max-width: 80%; height: auto;" alt="Photo Preview">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <h3 class="app-content-header mb-3">Timeline</h3>
        <div class="app-content timeline">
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
                ];
            @endphp
            @if ($groupedTransactions->count() > 0)
                @foreach ($groupedTransactions as $date => $transactionsByDate)
                    @php
                        $lastTransaction = $transactionsByDate->first();
                        $status = strtolower($lastTransaction['status']);
                        $dateColor = $statusMap[$status][1] ?? 'text-bg-secondary';
                    @endphp

                    <div class="app-content time-label"><span class="{{ $dateColor }}">{{ $date }}</span>
                    </div>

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
                            <i class="timeline-icon {{ $icon }} {{ $color }}"></i>
                            <div class="timeline-item">
                                <span class="time"> <i class="bi bi-clock-fill"></i> {{ $time }} </span>
                                <h3 class="timeline-header">
                                    @if ($status == 'maintenance')
                                        <span class="{{ $textColor }} fw-bold">Perbaikan</span>
                                    @elseif ($status == 'borrowed')
                                        <span class="{{ $textColor }} fw-bold">Dipinjam</span>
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
    </div>
    <!--end::App Main-->
    </div>
@endsection

@push('addon-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".gallery-photo").forEach(photo => {
                photo.addEventListener("click", function() {
                    let imageUrl = this.getAttribute("data-photo");
                    document.getElementById("modalPhoto").setAttribute("src", imageUrl);
                });
            });
        });
    </script>
@endpush
