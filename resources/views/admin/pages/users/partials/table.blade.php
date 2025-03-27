@foreach ($users as $user)
    <tr>
        <td>{{ $user->fullname }}</td>
        <td>{{ $user->email }}</td>
        <td class="text-capitalize">{{ $user->role }}</td>
        <td>
            @if ($user->is_active == true)
                <span class="badge d-inline-block text-center text-bg-success rounded-pill py-2"
                    style="min-width: 90px">ACTIVE</span>
            @else
                <span class="badge d-inline-block text-center text-bg-danger rounded-pill py-2"
                    style="min-width: 90px">INACTIVE</span>
            @endif
        </td>
        <td>
            <div class="d-flex">
                <a href="{{ route('users.show', encode_id($user->id)) }}" class="btn btn-primary mx-1" id="detail">
                    Detail</a>
            </div>
        </td>
    </tr>
@endforeach