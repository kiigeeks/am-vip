<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print QR Codes</title>
    <style>
        .qr-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; 
            gap: 20px;
            page-break-inside: avoid; 
        }
        
        .qr-item {
            width: 48%; 
            text-align: center;
            margin-bottom: 20px;
        }

        .qr-item img {
            width: 200px;
            height: 200px;
        }

        .product-info {
            font-size: 16px;
            font-weight: bold;
        }

        @media print {
            body { visibility: hidden; }
            .print-section { visibility: visible; position: absolute; top: 0; left: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="print-section qr-container">
        @foreach ($products as $product)
            <div class="qr-item">
                <p class="product-info">{{ $product->name }} ({{ $product->code }})</p>
                {!! QrCode::format('svg')->size(200)->generate(env('APP_URL') . '/products/public-detail/' . $product->code) !!}
            </div>
        @endforeach
    </div>

    <script>
        window.onload = function() {
            window.print(); 
        }
    </script>

</body>
</html>
