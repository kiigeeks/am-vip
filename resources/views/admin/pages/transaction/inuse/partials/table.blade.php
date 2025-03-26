@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->requested_by ?? '-' }}</td>
        <td>
            <div class="d-flex">
                <a href="{{ route('transaction_in_use.show', encode_id($transaction->id)) }}" class="btn btn-primary mx-1"
                    id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
