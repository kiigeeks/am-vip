@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->requested_by ?? '-' }}</td>
        <td>
            @if ($transaction->status == 'maintenance')
                <span class="badge d-inline-block text-center bg-warning rounded-pill text-uppercase py-2"
                    style="min-width: 90px">{{ $transaction->status }}</span>
            @elseif ($transaction->status == 'borrowed')
                <span class="badge d-inline-block text-center bg-info rounded-pill text-uppercase py-2"
                    style="min-width: 90px">{{ $transaction->status }}</span>
            @elseif($transaction->status == 'sold')
                <span class="badge d-inline-block text-center bg-secondary rounded-pill text-uppercase py-2"
                    style="min-width: 90px">{{ $transaction->status }}</span>
            @elseif($transaction->status == 'damaged')
                <span class="badge d-inline-block text-center bg-danger rounded-pill text-uppercase py-2"
                    style="min-width: 90px">{{ $transaction->status }}</span>
            @endif
        </td>
        <td class="position-relative">
            <span class="{{ \Carbon\Carbon::parse($transaction->due_date)->isPast() ? 'badge d-inline-block text-center bg-danger rounded-pill text-uppercase py-2 fs-7' : '' }}">{{ $transaction->due_date }}</span>
        </td>
        <td>
            <div class="d-flex">
                <a href="{{ route('transaction_in_progress.show', $transaction) }}" class="btn btn-primary mx-1"
                    id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
