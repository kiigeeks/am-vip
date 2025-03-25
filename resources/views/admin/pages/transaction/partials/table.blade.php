@foreach ($products as $product)
    <tr>
        <td><input type="checkbox" class="product-checkbox" value="{{ $product->id }}"></td>
        <td>{{ $product->code }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->product_category->name }}</td>
        <td class="text-capitalize">{{ $product->type }}</td>
        <td>
            <div class="d-flex">
                <a href="{{ route('products.show', encode_id($product->id)
                ) }}" class="btn btn-primary mx-1" id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
