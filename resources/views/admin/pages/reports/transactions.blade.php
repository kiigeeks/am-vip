<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Report</title>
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
            color:black; 
        }

        .bg-info {
            background-color: #0c6efa;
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
            flex-grow: 1;
            min-width: 250px;
            padding: 10px;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            text-transform: capitalize;
            font-size: 1.2rem;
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
                <h2 style="text-align: center; margin-bottom: 20px;">Transaction Report</h2>
                <div style="display: flex; justify-content: space-between">
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Office:
                        {{ $office }}</p>
                    @if ($status == 'maintenance')
                        <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Status:
                            Perbaikan</p>
                    @elseif ($status == 'borrowed')
                        <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Status:
                            Dipinjam</p>
                    @elseif($status == 'sold')
                        <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Status:
                            Terjual</p>
                    @elseif($status == 'damaged')
                        <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Status:
                            Rusak</p>
                    @endif
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">Start Date:
                        {{ $start_date ?? '-' }}</p>
                    <p style="text-transform: capitalize; font-size: 1.2rem; font-weight: 400;">End Date:
                        {{ $end_date ?? '-' }}</p>
                </div>
                <div class="row">
                    <div class="col-12">
                        @foreach ($transactions as $index => $transaction)
                            <div class="card">
                                <div class="card-header">
                                    <span>{{ $index + 1 }}. {{ $transaction->code }}</span>
                                    @if ($transaction->status == 'available')
                                        <span class="status-badge bg-success" style="min-width: 90px">
                                            Tersedia</span>
                                    @elseif ($transaction->status == 'maintenance')
                                        <span class="status-badge bg-warning" style="min-width: 90px">
                                            Perbaikan</span>
                                    @elseif ($transaction->status == 'borrowed')
                                        <span class="status-badge bg-info" style="min-width: 90px">
                                            Dipinjam</span>
                                    @elseif($transaction->status == 'in_use')
                                        <span class="status-badge" style="min-width: 90px; background-color: #660ff1;">
                                            Dipakai</span>
                                    @elseif($transaction->status == 'sold')
                                        <span class="status-badge bg-dark" style="min-width: 90px">
                                            Terjual</span>
                                    @elseif($transaction->status == 'damaged')
                                        <span class="status-badge bg-danger" style="min-width: 90px">
                                            Rusak</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <div class="info-row">
                                        <div class="info-col">
                                            <div class="info-item">
                                                <i class="bi bi-person"></i>
                                                <strong>Done by:</strong>
                                                {{ $transaction->user->fullname }}
                                            </div>
                                            <div class="info-item">
                                                <i class="bi bi-check-circle"></i>
                                                <strong>Approved by:</strong>
                                                {{ $transaction->approve->fullname }}
                                            </div>
                                            <div class="info-item">
                                                <i class="bi bi-calendar"></i>
                                                <strong>Due Date:</strong>
                                                {{ $transaction->due_date }}
                                            </div>
                                        </div>
                                        <div class="info-col">
                                            <div class="info-item">
                                                <i class="bi bi-building"></i>
                                                <strong>Office:</strong>
                                                {{ $transaction->office->name }}
                                            </div>
                                            <div class="info-item">
                                                <i class="bi bi-person-lines-fill"></i>
                                                <strong>Requested by:</strong>
                                                {{ $transaction->requested_by }}
                                            </div>
                                            <div class="info-item"
                                                style="display:flex; align-items: start;  {{ $transaction->note ? 'flex-direction: column;' : 'flex-direction: row;' }}">
                                                <div style="display: flex; flex-direction: row;">
                                                    <i class="bi bi-sticky"></i>
                                                    <strong>Note:</strong>
                                                </div>
                                                {{ $transaction->note ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="info-row">
                                        @foreach ($transaction->detail_transactions as $index => $detail)
                                            <div class="info-col">
                                                <p style="font-size: 1.2rem; font-weight: 600;">{{ $index + 1 }}.
                                                    {{ $detail->product->name }}</p>
                                                <div class="info-item">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                    <strong>Returned by:</strong>
                                                    {{ $detail->returned->fullname ?? 'Not returned' }}
                                                </div>
                                                <div class="info-item">
                                                    <i class="bi bi-calendar-check"></i>
                                                    <strong>Returned date:</strong>
                                                    {{ $detail->returned_date ?? '-' }}
                                                </div>
                                                <div class="info-item"
                                                    style="display:flex; align-items: start;  {{ $detail->note ? 'flex-direction: column;' : 'flex-direction: row;' }}">
                                                    <div style="display: flex; flex-direction: row;">
                                                        <i class="bi bi-card-text"></i>
                                                        <strong>Note:</strong>
                                                    </div>
                                                    {{ $detail->note ?? '-' }}
                                                </div>
                                                <div class="info-item"
                                                    style="display:flex; align-items: start;  {{ $detail->returned_note ? 'flex-direction: column;' : 'flex-direction: row;' }}">
                                                    <div style="display: flex; flex-direction: row;">
                                                        <i class="bi bi-pencil-square"></i>
                                                        <strong>Returned Note:</strong>
                                                    </div>
                                                    {{ $detail->returned_note ?? '-' }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
