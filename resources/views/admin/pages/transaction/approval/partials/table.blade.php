@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->user->fullname }}</td>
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
        <td>
            <div class="d-flex">
                <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-primary mx-1" id="detail">
                    Detail
                </a>
                <form action="" method="POST" class="mx-1">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i> Accept
                    </button>
                </form>
                <form action="" method="POST" class="mx-1">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-lg"></i> Reject
                    </button>
                </form>
            </div>
        </td>
    </tr>
@endforeach
