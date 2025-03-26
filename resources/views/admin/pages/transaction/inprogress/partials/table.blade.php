@foreach ($transactions as $transaction)
    <tr>
        <td>{{ $transaction->created_at }}</td>
        <td>{{ $transaction->code }}</td>
        <td>{{ $transaction->requested_by ?? '-' }}</td>
        <td>
            @if ($transaction->status == 'maintenance')
                <span class="badge d-inline-block text-center text-bg-warning rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Perbaikan</span>
            @elseif ($transaction->status == 'borrowed')
                <span class="badge d-inline-block text-center text-bg-primary rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Dipinjam</span>
            @elseif ($transaction->status == 'in_use')
                <span class="badge d-inline-block text-center rounded-pill text-uppercase py-2"
                    style="min-width: 90px;background-color: #660ff1; color: white;">Digunakan</span>
            @elseif($transaction->status == 'sold')
                <span class="badge d-inline-block text-center text-bg-secondary rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Terjual</span>
            @elseif($transaction->status == 'damaged')
                <span class="badge d-inline-block text-center text-bg-danger rounded-pill text-uppercase py-2"
                    style="min-width: 90px">Rusak</span>
            @endif
        </td>
        <td class="position-relative">
            <span class="{{ \Carbon\Carbon::parse($transaction->due_date)->isPast() && $transaction->status != 'in_use' ? 'badge d-inline-block text-center bg-danger rounded-pill text-uppercase py-2 fs-7' : '' }}">{{ $transaction->due_date }}</span>
        </td>
        <td>
            <div class="d-flex">
                <a href="{{ route('transaction_in_progress.show', encode_id($transaction->id)) }}" class="btn btn-primary mx-1"
                    id="detail">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@endforeach
