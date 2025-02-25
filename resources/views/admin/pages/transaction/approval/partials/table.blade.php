@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->user->fullname }}</td>
        <td class="text-capitalize">{{ $transaction->status }}</td>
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
