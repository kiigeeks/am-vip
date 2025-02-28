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
                        <li class="breadcrumb-item"><a href="{{ route('transaction_in_progress.index') }}">Transactions In-Progress</a></li>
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
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->status ?? '-' }}" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">User</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->user->fullname ?? '-' }}" readonly>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="form-label">Approved By</label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->approve->fullname ?? '-' }}" readonly>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <label class="form-label">Returned Date</label>
                                <input type="date" class="form-control" value="{{ $transaction->returned_date ?? '-' }}"
                                    readonly>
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

                            <div class="col-md-6 mb-2">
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
                                {{ $detailTransaction->product->name }}</h3>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Return Status</label>
                                    @if ($detailTransaction->is_return == true)
                                        <input type="text " class="form-control text-muted" value="Product Has Been Returned"
                                            readonly>
                                    @elseif ($detailTransaction->is_return == false)
                                        <input type="text " class="form-control text-muted" value="Product Has Not Been Returned"
                                            readonly>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Returned By</label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->user_returned_id ?? '-' }}" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Returned Date</label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->returned_date ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control" value="{{ $detailTransaction->note ?? '-' }}"
                                        readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2 d-flex flex-column align-items-start">
                                    <label class="form-label">Returned Photo</label>
                                     @if($detailTransaction->photo_returned)
                                        <img src="{{ asset('storage/' . $detailTransaction->photo_returned) }}"
                                            class="gallery-photo rounded shadow-sm"
                                            style="height: 20rem; object-fit: contain; transition: transform 0.3s ease-in-out; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);"
                                            data-photo="{{ asset('storage/' . $detailTransaction->photo_returned) }}"
                                            data-bs-toggle="modal" data-bs-target="#viewPhotoModal">
                                    @else
                                       <div class="bg-light p-4 rounded shadow-sm">
                                            <p class="text-muted mb-0">No photo available</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-2 d-flex flex-column align-items-start">
                                    <label class="form-label">Initial Condition Photo</label>
                                     @if ($detailTransaction->photo)
                                        <img src="{{ asset('storage/' . $detailTransaction->photo) }}"
                                            class="gallery-photo rounded shadow-sm"
                                            style="height: 20rem; object-fit: contain; transition: transform 0.3s ease-in-out; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);"
                                            data-photo="{{ asset('storage/' . $detailTransaction->photo) }}"
                                            data-bs-toggle="modal" data-bs-target="#viewPhotoModal">
                                    @else
                                        <div class="bg-light p-4 rounded shadow-sm">
                                            <p class="text-muted mb-0">No photo available</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-4"> {{-- Separator for each transaction detail --}}
                        @endforeach
                    </div>
                </div>
                <a href={{ route('transaction_in_progress.index') }} class="btn btn-danger my-4">Back</a>
                <form id="finish-form" action="{{ route('transaction_in_progress.finish', $transaction->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="btn btn-success my-4 float-end submitButton" onclick="confirmFinish()">
                        Finish
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
@push('addon-script')
    <script>
        function confirmFinish() {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Transaksi ini akan diselesaikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Selesaikan!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("finish-form").submit();
                }
            });
        }
    </script>
@endpush