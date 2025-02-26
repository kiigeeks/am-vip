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
                            <h3 class="mb-0">Specification</h3>
                        </div>
                    </div>
                    <div class="app-content  ">

                        <!-- Details Section -->
                        <div class="card card-secondary">
                            <div class="card-header">
                                <h3 class="card-title">Product's Data</h3>
                            </div>
                            <form action="{{ route('users.store', $product->store) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body pt-4">
                                    <div class="row mb-2">
                                        <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">
                                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkaFSazWmYrieiiZHXPmQ10eKOazMD_a0qsA&s"
                                                alt="Product Image" class="rounded-5 img-fluid main-image ">
                                        </div>
                                        <div class="col-12 col-lg-4 ">
                                            <div class="form-group">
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

                                            <div class="form-group">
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

                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                    placeholder="Description" required disabled>{{ old('description', $product->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="photo">Photo</label>
                                                <input type="file"
                                                    class="form-control @error('photo') is-invalid @enderror" id="photo"
                                                    name="photo" required disabled>
                                                @error('photo')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="category">Category</label>
                                                <select class="form-control @error('category') is-invalid @enderror"
                                                    id="category" name="category" required disabled>
                                                    <option value="">Choose a category</option>
                                                    <option value="IT" {{ old('category') == 'IT' ? 'selected' : '' }}>
                                                        IT
                                                    </option>
                                                    <option value="HR" {{ old('category') == 'HR' ? 'selected' : '' }}>
                                                        HR
                                                    </option>
                                                    <option value="Finance"
                                                        {{ old('category') == 'Finance' ? 'selected' : '' }}>Finance
                                                    </option>
                                                    <option value="Marketing"
                                                        {{ old('category') == 'Marketing' ? 'selected' : '' }}>
                                                        Marketing
                                                    </option>
                                                </select>
                                                @error('category')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="office">Office</label>
                                                <select class="form-control @error('office') is-invalid @enderror"
                                                    id="office" name="office" required disabled>
                                                    <option value="">Choose an office</option>
                                                    <option value="New York"
                                                        {{ old('office') == 'New York' ? 'selected' : '' }}>New York
                                                    </option>
                                                    <option value="London"
                                                        {{ old('office') == 'London' ? 'selected' : '' }}>
                                                        London</option>
                                                    <option value="Tokyo"
                                                        {{ old('office') == 'Tokyo' ? 'selected' : '' }}>
                                                        Tokyo</option>
                                                    <option value="Singapore"
                                                        {{ old('office') == 'Singapore' ? 'selected' : '' }}>Singapore
                                                    </option>
                                                </select>
                                                @error('office')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>


                                            <div class="form-group">
                                                <label for="type">Type</label>
                                                <input type="text"
                                                    class="form-control @error('type') is-invalid @enderror" id="type"
                                                    name="type" placeholder="Type" required
                                                    value="{{ old('type', $product->type) }}" disabled>
                                                @error('type')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select class="form-control @error('status') is-invalid @enderror"
                                                    id="status" name="status" required disabled>
                                                    <option value="">Choose a status</option>
                                                    <option value="available"
                                                        {{ old('status') == 'available' ? 'selected' : '' }}>
                                                        Available</option>
                                                    <option value="maintenance"
                                                        {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                                                        Maintenance
                                                    </option>
                                                    <option value="borrowed"
                                                        {{ old('status') == 'borrowed' ? 'selected' : '' }}>Borrowed
                                                    </option>
                                                    <option value="sold"
                                                        {{ old('status') == 'sold' ? 'selected' : '' }}>
                                                        Sold</option>
                                                    <option value="damaged"
                                                        {{ old('status') == 'damaged' ? 'selected' : '' }}>Damaged
                                                    </option>

                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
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
                                            <div class="form-group">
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

                                            <div class="form-group">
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

                                            <div class="form-group">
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

                                            <div class="form-group">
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

                                            <div class="form-group">
                                                <label for="due_date">Due Date</label>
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

                                            <div class="form-group">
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

                                            <div class="form-group">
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

                                            <div class="form-group">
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
                            <button class="btn btn-warning text-nowrap"><i class="bi bi-cart me-2"></i>Order</button>
                        </div>
                    </div>
            </div>
        </div>
        {{-- Gallery --}}
        <div class="app-content-header d-flex justify-content-between">
            <h3 class="mb-0" style="width: fit-content;">Gallery</h3>
        </div>
        <div class="app-content">
            <div class="d-flex flex-row overflow-auto gap-3 p-2 border rounded"
                style="white-space: nowrap; max-width: 100%;">
                @foreach ($product->product_galleries as $galleries)
                    <img src="{{ asset('storage/' . $galleries->photo) }}" class="gallery-photo rounded-border"
                        style="height: 200px; object-fit: cover; transition: transform 0.3s ease-in-out; cursor: pointer;"
                        alt="{{ $galleries->name }}" data-photo="{{ asset('storage/' . $galleries->photo) }}"
                        data-bs-toggle="modal" data-bs-target="#viewPhotoModal">
                @endforeach
            </div>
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
        <div class="app-content-header">
            <h3 class="mb-0">Timeline</h3>
        </div>
        <div class="app-content">
            <div class="timeline">
                <div class="time-label"><span class="text-bg-success">20 Feb 2025</span></div>
                <div>
                    <i class="timeline-icon bi bi-check-circle text-bg-success"></i>

                    <div class="timeline-item">
                        <span class="time"> <i class="bi bi-clock-fill"></i> 12:05 </span>
                        <h3 class="timeline-header">
                            <span class="text-success fw-bold">Available</span> declared by Agung
                        </h3>
                        <div class="timeline-body">
                            Hewan apa yang paling susah menyampaikan pendapat? Se-mute.
                        </div>
                        {{-- <div class="timeline-footer">
                                                    <a class="btn btn-primary btn-sm">Read more</a>
                                                    <a class="btn btn-danger btn-sm">Delete</a>
                                                </div> --}}
                    </div>
                </div>
                <div>
                    <i class="timeline-icon bi bi-wrench text-bg-warning"></i>
                    <div class="timeline-item">
                        <span class="time"> <i class="bi bi-clock-fill"></i> 5 mins ago </span>
                        <h3 class="timeline-header no-border">
                            <span class="text-warning fw-bold">Maintenance</span> declared by Udin
                        </h3>
                    </div>
                </div>
                <div>
                    <i class="timeline-icon bi bi-box-seam text-bg-primary"></i>
                    <div class="timeline-item">
                        <span class="time"> <i class="bi bi-clock-fill"></i> 27 mins ago </span>
                        <h3 class="timeline-header">
                            <span class="text-primary fw-bold">Borrowed</span> declared by Andi
                        </h3>
                        <div class="timeline-body">
                            Kalau hidup kamu diselimuti masalah, itu tandanya kamu manusia. Kalau
                            kamu diselimuti wijen, berarti selama ini kamu onde-onde.
                        </div>
                        {{-- <div class="timeline-footer">
                                                    <a class="btn btn-warning btn-sm">View comment</a>
                                                </div> --}}
                    </div>
                </div>

                <div class="time-label"><span class="text-bg-success">16 Feb 2025</span></div>
                <div>
                    <i class="timeline-icon bi bi-cart-check text-bg-secondary"></i>
                    <div class="timeline-item">
                        <span class="time"> <i class="bi bi-clock-fill"></i> 2 days ago </span>
                        <h3 class="timeline-header">
                            <span class="text-secondary fw-bold">Sold</span> declared by Edi
                        </h3>
                        <div class="timeline-body">
                            <div class="d-flex justify-content-center overflow-auto" style="max-width: 100%;">
                                <img src="https://cdn1-production-images-kly.akamaized.net/1ejT_GA_6ebCPOj2XiTFWNWodFk=/500x500/smart/filters:quality(75):strip_icc():format(webp)/kly-media-production/medias/3476261/original/025563500_1623141853-4_1cak.jpg"
                                    style="max-width: 100%; height: auto; display: block;">
                            </div>
                        </div>
                    </div>
                </div>


                <div>
                    <i class="timeline-icon bi bi-exclamation-triangle text-bg-danger"></i>
                    <div class="timeline-item">
                        <span class="time"> <i class="bi bi-clock-fill"></i> 5 days ago </span>
                        <h3 class="timeline-header"><span class="text-danger fw-bold">Damaged</span>
                            declared by Santi
                        </h3>

                        <div class="timeline-body">
                            <div class="d-flex justify-content-center overflow-auto" style="max-width: 100%;">
                                <img src="https://cdn-brilio-net.akamaized.net/webp/news/2021/09/07/213016/1200xauto-11-status-facebook-lucu-jual-barang-rusak-ini-bikin-tepuk-jidat-210907a.jpg"
                                    style="max-width: 100%; height: auto; display: block;">
                            </div>
                        </div>
                        <div class="timeline-footer">
                            <a href="#" class="btn btn-sm text-bg-warning"> See comments </a>
                        </div>
                    </div>
                </div>
            </div>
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

            let orderButton = document.querySelector(".btn-warning");
            orderButton.addEventListener("click", function() {
                event.preventDefault();
                let selectedProducts = [];
                    selectedProducts.push(@json($product));
                Swal.fire({
                    title: "Konfirmasi Transaksi",
                    icon: "warning",
                    html: `
            <p>Apakah Anda ingin membuat transaksi ini?</p>
            <ul>
                ${selectedProducts.map(product => `<li>${product.code} - ${product.name} (${product.type})</li>`).join('')}
            </ul>
            <select id="transactionStatus" class="swal2-select">
                <option value="maintenance">Maintenance</option>
                <option value="borrowed">Borrowed</option>
                <option value="sold">Sold</option>
                <option value="damaged">Damaged</option>
            </select>
        `,
                    showCancelButton: true,
                    confirmButtonText: "Lanjutkan",
                    cancelButtonText: "Batal",
                    preConfirm: () => {
                        let transactionStatus = document.getElementById("transactionStatus")
                            .value;
                        return {
                            products: selectedProducts,
                            status: transactionStatus,
                            office_id: @json($product->office_id)
                        };
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        let queryParams = result.value.products.map(product =>
                            `product_id[]=${product.id}`).join('&');
                        let url =
                            `{{ route('transaction.confirmation') }}?${queryParams}&office_id=${result.value.office_id}&status=${result.value.status}`;
                        window.location.href = url;
                    }
                });
            });

        });
    </script>
@endpush
