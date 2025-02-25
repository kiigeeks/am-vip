@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->user->fullname }}</td>
        <td class="text-capitalize">{{ $transaction->status }}</td>
        <td>
            <div class="d-flex">
                <a href="" class="btn btn-primary mx-1" id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
