@extends('admin.layouts.main')

@section('title', 'Detail Transaction')

@section('container')
    <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name='status' value="{{ $status }}">
        <input type="hidden" name="office_id" value="{{ $officeId }}">
        
        @foreach ($products as $index => $product)
            <div class="product-item">
                <p>{{ $product->name }} ({{ $product->type }})</p>
                <input type="file" id="productPhoto{{ $index }}" name="photos[{{ $product->id }}]" accept="image/*" max-file-size="2MB">
            </div>
        @endforeach

        <button type="submit" class="btn btn-success">Save Transaction</button>
    </form>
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
                    let resizedDataUrl = canvas.toDataURL('image/jpeg', 0.7); // You can set the quality here (0.7 for 70%)

                    fetch(resizedDataUrl)
                        .then(res => res.blob())
                        .then(blob => {
                            let resizedFile = new File([blob], file.name, { type: 'image/jpeg' });
                            let formData = new FormData();
                            formData.append('photo', resizedFile);
                            formData.append('office_id', document.querySelector('[name="office_id"]').value);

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