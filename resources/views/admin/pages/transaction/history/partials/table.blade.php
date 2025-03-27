@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->requested_by }}</td>
        <td>{{ $transaction->due_date ?? '-' }}</td>
        <td>
            @if ($transaction->status_transaction == 'pending')
                <span class="badge d-inline-block text-center text-bg-warning text-dark rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Pending</span>
            @elseif ($transaction->status_transaction == 'success')
                <span class="badge d-inline-block text-center text-bg-success rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Success</span>
            @elseif ($transaction->status_transaction == 'returned')
                <span class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Returned</span>
            @else
                <span class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Canceled</span>
            @endif
        </td>
        <td>
            <div class="d-flex">
                <a href="{{ route('transactions.show', encode_id($transaction->id)) }}" class="btn btn-primary mx-1" id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
