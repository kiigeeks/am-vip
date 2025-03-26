@extends('admin.layouts.main')

@section('title', 'Detail Transaction')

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
                        <li class="breadcrumb-item"><a href="{{ route('transaction_approval.index') }}">Transactions
                                Approval</a></li>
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
                <div class="card card-secondary mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Transaction Details</h3>
                    </div>

                    <div class="card-body container-fluid">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Code</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->code ?? '-' }}" readonly>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="form-label">Status</label>

                                @if ($transaction->status == 'maintenance')
                                   <input type="text" class="text-capitalize form-control"
                                    value="Perbaikan" readonly>
                                @elseif ($transaction->status == 'borrowed')
                                     <input type="text" class="text-capitalize form-control"
                                    value="Dipinjam" readonly>
                                @elseif ($transaction->status == 'in_use')
                                     <input type="text" class="text-capitalize form-control"
                                    value="Digunakan" readonly>
                                @elseif($transaction->status == 'sold')
                                    <input type="text" class="text-capitalize form-control"
                                    value="Terjual" readonly>
                                @elseif($transaction->status == 'damaged')
                                    <input type="text" class="text-capitalize form-control"
                                    value="Rusak" readonly>
                                @endif
                                
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Name</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->user->fullname ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Due Date</label>
                                <input type="date" class="form-control" value="{{ $transaction->due_date ?? '-' }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Office ID</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->office->name ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Status Transaction</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->status_transaction ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="form-label">Note</label>
                                <textarea class="form-control" rows="3" readonly>{{ $transaction->note ?? '-' }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title">Product Details</h3>
                    </div>

                    <div class="card-body">
                        @foreach ($detailTransactions as $detailTransaction)
                            <h3 class="text-capitalize fw-bold mb-4">{{ $detailTransaction->product->code }} -
                                {{ $detailTransaction->product->name }}
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->note ?? '-' }}" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Initial Condition Photo</label>
                                    @if ($detailTransaction->photo)
                                        <img src="{{ asset('storage/' . $detailTransaction->photo) }}" alt="Product Photo"
                                            class="img-fluid rounded d-block" style="max-height: 40rem;">
                                    @else
                                        <input type="text" class="form-control text-muted" value="No photo available"
                                            readonly>
                                    @endif
                                </div>
                            </div>

                            <hr class="my-4"> {{-- Separator for each transaction detail --}}
                        @endforeach
                    </div>
                </div>
                <a href={{ route('transaction_approval.index') }} class="btn btn-danger my-4">Back</a>
                <div class="float-sm-end">
                    <div class="float-sm-end">
                        <form id="approve-form" action="{{ route('transaction_approval.accept', $transaction->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-success my-4 submitButton" onclick="confirmApprove()">
                                <i class="bi bi-check-lg me-2"></i>Approve
                            </button>
                        </form>
                        <form id="reject-form" action="{{ route('transaction_approval.reject', $transaction->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-danger my-4 submitButton" onclick="confirmReject()">
                                <i class="bi bi-x-lg me-2"></i>Reject
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('addon-script')
    <script>
        function confirmApprove() {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Transaksi ini akan disetujui dan transaksi lain dengan produk yang sama akan dicancel secara otomatis!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Approve!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("approve-form").submit();
                }
            });
        }

        function confirmReject() {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Transaksi ini akan ditolak!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Ya, Tolak!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("reject-form").submit();
                }
            });
        }
    </script>
@endpush
