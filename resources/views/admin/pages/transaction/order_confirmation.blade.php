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
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <input type="hidden" name='status' value="{{ $status }}">
                                    <label class="fw-light">Status:
                                        @if ($status == 'maintenance')
                                            <span
                                                class="badge ms-2 d-inline-block text-center bg-warning rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif ($status == 'borrowed')
                                            <span
                                                class="badge ms-2 d-inline-block text-center bg-info rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif($status == 'sold')
                                            <span
                                                class="badge ms-2 d-inline-block text-center bg-secondary rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @elseif($status == 'damaged')
                                            <span
                                                class="badge ms-2 d-inline-block text-center bg-danger rounded-3 text-uppercase py-2"
                                                style="min-width: 90px">{{ $status }}</span>
                                        @endif
                                    </label>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                <label for="due_date">Tanggal Pengembalian:</label>
                                <input type="date" name="due_date" value ="{{ $due_date }}" id="" readonly
                                    class="form-control" style="width: fit-content">
                                </div>
                            </div>


                            <input type="hidden" name="office_id" value="{{ $officeId }}">
                            @foreach ($products as $index => $product)
                                <div class="form-group mt-2 mb-3">
                                    <label for="photos[{{ $product->id }}]">{{ $product->code }} - {{ $product->name }}
                                    </label>
                                    <input type="file" id="productPhoto{{ $index }}"
                                        class="form-control @error('photo') is-invalid @enderror"
                                        name="photos[{{ $product->id }}]" accept="image/*" max-file-size="2MB" required>
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-success">Submit</button>
                            <a href="{{ route('transactions.index') }}" class="btn btn-danger">Back</a>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </div>

@endsection



@push('scripts')
    <script>
        document.getElementById('productPhoto').addEventListener('change', function(event) {
            let file = event.target.files[0];

            if (file) {
                let img = new Image();
                let reader = new FileReader();

                reader.onload = function(e) {
                    img.onload = function() {
                        let canvas = document.createElement('canvas');
                        let ctx = canvas.getContext('2d');

                        const MAX_WIDTH = 800;
                        const MAX_HEIGHT = 800;

                        let width = img.width;
                        let height = img.height;

                        if (width > height) {
                            if (width > MAX_WIDTH) {
                                height = Math.round(height * (MAX_WIDTH / width));
                                width = MAX_WIDTH;
                            }
                        } else {
                            if (height > MAX_HEIGHT) {
                                width = Math.round(width * (MAX_HEIGHT / height));
                                height = MAX_HEIGHT;
                            }
                        }

                        canvas.width = width;
                        canvas.height = height;

                        ctx.drawImage(img, 0, 0, width, height);
                        let resizedDataUrl = canvas.toDataURL('image/jpeg',
                            0.7); // You can set the quality here (0.7 for 70%)

                        fetch(resizedDataUrl)
                            .then(res => res.blob())
                            .then(blob => {
                                let resizedFile = new File([blob], file.name, {
                                    type: 'image/jpeg'
                                });
                                let formData = new FormData();
                                formData.append('photo', resizedFile);
                                formData.append('office_id', document.querySelector(
                                    '[name="office_id"]').value);

                                fetch('/your-upload-endpoint', {
                                    method: 'POST',
                                    body: formData
                                }).then(response => response.json()).then(data => {
                                    console.log('Upload success:', data);
                                }).catch(error => {
                                    console.error('Error uploading resized image:', error);
                                });
                            });
                    };

                    img.src = e.target.result;
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
