@extends('admin.layouts.main')

@section('title', 'Order Confirmation')

@section('container')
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

    <div class="content-wrapper mt-2">
        <section class="content">
            <div class="container-fluid">
                <div class="card card-secondary">
                    <div class="card-header ">
                        <h3 class="card-title">Order Confirmation</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="d-flex flex-column flex-xl-row justify-content-between">
                                <!-- Left Column -->
                                <div class="d-flex flex-column w-100">
                                    <!-- Hidden Inputs -->
                                    <input type="hidden" name="requested_by" value="{{ $requested_by }}">
                                    <input type="hidden" name="note" value="{{ $note }}">
                                    <input type="hidden" name="status" value="{{ $status }}">

                                    <!-- Status Label & Badge -->
                                    <div class="d-flex align-items-center mb-3">
                                        <label class="fw-light me-2" style="min-width: 120px;">Status:</label>
                                        @if ($status == 'maintenance')
                                            <span class="badge bg-warning rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif ($status == 'borrowed')
                                            <span class="badge bg-info rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif($status == 'sold')
                                            <span class="badge bg-secondary rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif($status == 'damaged')
                                            <span class="badge bg-danger rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @endif
                                    </div>

                                    <!-- Note Label & Textarea on the same row -->
                                    <div class="d-flex align-items-center mb-3">
                                        <label for="note" class="fw-light me-2" style="min-width: 120px;">Note:</label>
                                        <textarea id="note" class="form-control w-75 border text-tertiary border-tertiary p-2"
                                            style="border-radius: 5px; height: 6em; resize: vertical; width: 25rem;" placeholder="Masukkan Note" name="note">{{ $note }}</textarea>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                
                                <div class="d-flex flex-column w-100">
                                    <!-- Requested By Row -->
                                    <div class="d-flex align-items-center mb-3 gap-2">
                                        <label for="requested_by" class="text-nowrap ms-xl-3"
                                            style="min-width: 120px;">Requested By:</label>
                                        <input type="text" name="requested_by" class="form-control w-75"
                                            value="{{ $requested_by }}" readonly>
                                    </div>

                                    @if ($due_date != null)
                                        <!-- Due Date Row -->
                                        <div class="d-flex align-items-center mb-3 gap-2">
                                            <label for="due_date" class="text-nowrap ms-xl-3" style="min-width: 120px;">Due
                                                Date:</label>
                                            <input type="date" name="due_date" value="{{ $due_date }}" readonly
                                                class="form-control w-75" style="width: fit-content;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Product Photos Section -->
                            <input type="hidden" name="office_id" value="{{ $officeId }}">
                                @foreach ($products as $index => $product)
                                    <hr>
                                    <h3 class="text-capitalize fw-semibold fs-5 my-2">{{ $product->code }} -
                                        {{ $product->name }}</h3>
                                    <div class="form-group mb-3 container-fluid">
                                        <div class="row">
                                            <div class="d-flex col-xl-6 mb-2 p-0">
                                                <label style="min-width: 120px">Product Photo: </label>
                                                <input type="file" id="productPhoto{{ $index }}"
                                                    class="form-control @error('photo') is-invalid @enderror w-75 ms-2"
                                                    name="photos[{{ $product->id }}]" accept="image/*" required
                                                    style="height: fit-content">
                                            </div>
                                            <div class="d-flex col-xl-6 mb-2 p-0">
                                                <label for="product_note" class="fw-light ms-xl-3"
                                                    style="min-width: 120px;">Note
                                                    Produk:</label>
                                                <textarea class="form-control w-75 border text-tertiary border-tertiary p-2 ms-2" id="product_note"
                                                    style="border-radius: 5px; height: 6em; resize: vertical; width: 25rem;" placeholder="Masukkan Note Produk"
                                                    name="product_notes[{{ $product->id }}]"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            <!-- Submit & Back Buttons -->
                            <div class="card-footer d-flex gap-2">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <a href="{{ route('transactions.index') }}" class="btn btn-danger">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
