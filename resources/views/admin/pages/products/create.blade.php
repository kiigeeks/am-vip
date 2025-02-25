@extends('admin.layouts.main')

@section('title', 'Create Product')

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush

@section('container')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Create Product</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">Create Product</h3>
                        </div>
                        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Product Name</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" placeholder="Product Name" required
                                                value="{{ old('name') }}">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="photo">Photo</label>
                                            <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                                id="photo" name="photo" accept="image/*">
                                            @error('photo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                        placeholder="Product Description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="categorySelect">Select a Category:</label>
                                            <select class="form-control @error('category_id') is-invalid @enderror" id="categorySelect" name="category_id">
                                                <option disabled selected>Choose a category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="officeSelect">Select an Office:</label>
                                            <select class="form-control @error('office_id') is-invalid @enderror" id="officeSelect" name="office_id">
                                                <option disabled selected>Choose an office</option>
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}" {{ old('office_id') == $office->id ? 'selected' : '' }}>
                                                        {{ $office->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('office_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="product_type">Type</label>
                                    <select class="form-control @error('product_type') is-invalid @enderror" id="product_type"
                                        name="product_type" required>
                                        <option value="">Choose Type</option>
                                        <option value="software" {{ old('product_type') == 'software' ? 'selected' : '' }}>Software
                                        </option>
                                        <option value="hardware" {{ old('product_type') == 'hardware' ? 'selected' : '' }}>Hardware
                                        </option>
                                    </select>
                                    @error('product_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-2">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">Choose Status</option>
                                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="borrowed" {{ old('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                                        <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                        <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if (Auth::user()->role == 'superadmin' || Auth::user()->role == 'manager')
                                    <div class="form-group mt-2">
                                        <label for="is_active">Is Active</label>
                                        <select class="form-control @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
                                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                @endif

                                <h3 class="my-4">Specification</h3>
                                <div class="row">
                                    @foreach (['merk', 'type', 'model', 'serial_number', 'price', 'due_date', 'purchase_date', 'warranty_date'] as $field)
                                        <div class="col-md-6 mt-2">
                                            <div class="form-group">
                                                <label for="{{ $field }}">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
                                                <input 
                                                    type="{{ in_array($field, ['due_date', 'purchase_date', 'warranty_date']) ? 'date' : ($field === 'price' ? 'number' : 'text') }}" 
                                                    class="form-control @error($field) is-invalid @enderror"
                                                    id="{{ $field }}" 
                                                    name="{{ $field }}"
                                                    placeholder="{{ in_array($field, ['due_date', 'purchase_date', 'warranty_date']) ? 'Date' : ucfirst(str_replace('_', ' ', $field)) }}" 
                                                    value="{{ old($field) }}">
                                                @error($field)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="form-group mt-2">
                                    <label for="supplier_notes">Supplier Notes</label>
                                    <textarea class="form-control @error('supplier_notes') is-invalid @enderror" id="supplier_notes"
                                        name="supplier_notes">{{ old('supplier_notes') }}</textarea>
                                    @error('supplier_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <a href="{{ route('products.index') }}" class="btn btn-danger">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
