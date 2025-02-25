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
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label class="form-label"><strong>Code</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->code ?? '-' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><strong>Status</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->status ?? '-' }}" readonly>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label class="form-label"><strong>User ID</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->user->fullname ?? '-' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><strong>Approve ID</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->approve_id ?? '-' }}" readonly>
                            </div>
                        </div>

                        <div class="row mb-2">

                            <div class="col-md-6">
                                <label class="form-label"><strong>Returned Date</strong></label>
                                <input type="date" class="form-control" value="{{ $transaction->returned_date ?? '-' }}"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><strong>Due Date</strong></label>
                                <input type="date" class="form-control" value="{{ $transaction->due_date ?? '-' }}"
                                    readonly>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label class="form-label"><strong>Office ID</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->office->name ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><strong>Status Transaction</strong></label>
                                <input type="text" class="text-capitalize form-control"
                                    value="{{ $transaction->status_transaction ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">

                            <div class="col-md-6">
                                <label class="form-label"><strong>Note</strong></label>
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
                            <h3 class="text-capitalize fw-bold mb-4">{{ $detailTransaction->product->code }} - {{ $detailTransaction->product->name }}</h3>


                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Is Return</strong></label>
                                    @if ($detailTransaction->is_return == true)
                                        <input type="text " class="form-control text-muted" value="Product Has Been Returned"
                                            readonly>
                                    @elseif ($detailTransaction->is_return == false)
                                        <input type="text " class="form-control text-muted" value="Product Has Not Been Returned"
                                            readonly>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>User Returned ID</strong></label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->user_returned_id ?? '-' }}" readonly>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Returned Date</strong></label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->returned_date ?? '-' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Note</strong></label>
                                    <input type="text" class="form-control"
                                        value="{{ $detailTransaction->note ?? '-' }}" readonly>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Photo Returned</strong></label>
                                    @if ($detailTransaction->photo_returned)
                                        <img src="{{ asset('storage/' . $detailTransaction->photo_returned) }}"
                                            alt="Returned Photo" class="img-fluid rounded mb-2 d-block"
                                            style="max-width: 200px;">
                                    @else
                                        <input type="text" class="form-control text-muted" value="No photo available"
                                            readonly>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Initial Condition Photo</strong></label>
                                    @if ($detailTransaction->photo)
                                        <img src="{{ asset('storage/' . $detailTransaction->photo) }}"
                                            alt="Product Photo" class="img-fluid rounded mb-2 d-block"
                                            style="max-height: 40rem;">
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

                        <a href={{ route('transaction.approval.index') }} class="btn btn-danger my-4">Back</a>
            </div>
        </section>
    </div>
@endsection
