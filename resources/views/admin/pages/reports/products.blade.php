<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        @page {
            margin-top: 10mm
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f4f6f9;
        }

        .content-wrapper {
            margin-top: 20px;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding: 10px;
            background-color: #6c747e;
            color: #fff;
            font-size: 1.2rem;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            font-weight: 600;
        }

        .card-header span {
            max-width: 50%;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #fff;
            text-align: center;
        }

        .bg-success {
            background-color: #28a745;
        }

        .bg-warning {
            background-color: #ffc107;
        }

        .bg-info {
            background-color: #17a2b8;
        }

        .bg-dark {
            background-color: #343a40;
        }

        .bg-danger {
            background-color: #dc3545;
        }

        .card-body {
            padding: 10px;
        }

        .info-row {
            display: flex;
            flex-wrap: wrap;
        }

        .info-col {
            flex: 1;
            min-width: 250px;
            padding: 10px;
        }

        .info-item {
            display: flex;
            margin-bottom: 1.5rem;
            text-transform: capitalize;
            font-size: 1.2rem;
            align-items: center;
        }

        .info-item i {
            font-size: 1.5rem;
        }

        .info-item strong {
            margin-left: 10px;
            margin-right: 10px;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <section class="content">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 20px; font-size: 1.4rem;">Product Report</h2>
                <div style="display: flex; justify-content: space-between">
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Office: {{ $office }}</p>
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Status: {{ $status }}</p>
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Type: {{ $type }}</p>
                </div>
                @for ($i = 0; $i < 3; $i++)
                    @foreach ($products as $index => $product)
                        <div class="card">
                            <div class="card-header">
                                <span> {{ $index + 1 }}. {{ $product->code }} - {{ $product->name }}</span>
                                @if ($product->status == 'available')
                                    <span class="status-badge bg-success" style="min-width: 90px">
                                        {{ $product->status }}</span>
                                @elseif ($product->status == 'maintenance')
                                    <span class="status-badge bg-warning" style="min-width: 90px">
                                        {{ $product->status }}</span>
                                @elseif ($product->status == 'borrowed')
                                    <span class="status-badge bg-info" style="min-width: 90px">
                                        {{ $product->status }}</span>
                                @elseif($product->status == 'sold')
                                    <span class="status-badge bg-dark" style="min-width: 90px">
                                        {{ $product->status }}</span>
                                @elseif($product->status == 'damaged')
                                    <span class="status-badge bg-danger" style="min-width: 90px">
                                        {{ $product->status }}</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="info-row">
                                    <div class="info-col">
                                        <div class="info-item"><i class="bi bi-box"></i><strong> Type:</strong>
                                            {{ $product->type }}</div>
                                        <div class="info-item"><i class="bi bi-tags"></i><strong> Category:</strong>
                                            {{ $product->product_category->name }}</div>
                                        <div class="info-item"><i class="bi bi-building"></i><strong> Office:</strong>
                                            {{ $product->office->name }}</div>
                                        <div class="info-item"
                                            style="display:flex; align-items: start;  {{ $product->description ? 'flex-direction: column;' : 'flex-direction: row;' }}">
                                            <div style="display: flex; flex-direction: row;">
                                                <i class="bi bi-card-text"></i>
                                                <strong>Description:</strong>
                                            </div>
                                            {{ $product->description ?? '-' }}
                                        </div>

                                    </div>
                                    <div class="info-col">
                                        <div class="info-item"><i class="bi bi-award"></i><strong> Brand:</strong>
                                            {{ $product->specification->merk }}</div>
                                        <div class="info-item"><i class="bi bi-gear"></i><strong> Model:</strong>
                                            {{ $product->specification->model }}</div>
                                        <div class="info-item"><i class="bi bi-upc"></i><strong> Serial Number:</strong>
                                            {{ $product->specification->serial_number }}</div>
                                        <div class="info-item"
                                            style="display:flex; align-items: start;  {{ $product->specification->supplier_notes ? 'flex-direction: column;' : 'flex-direction: row;' }}">
                                            <div style="display: flex; flex-direction: row;">
                                                <i class="bi bi-card-text"></i>
                                                <strong>Note:</strong>
                                            </div>
                                            {{ $product->specification->supplier_notes ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </section>
    </div>
</body>

</html>
