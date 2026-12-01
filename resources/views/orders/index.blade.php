<h1>Your orders</h1>
@if (session('status'))<p class="status">{{ session('status') }}</p>@endif
@if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
<table>
    <tr><th>Order</th><th>Status</th><th>Total</th><th>Placed</th><th></th></tr>
    @foreach ($orders as $o)
        <tr>
            <td>{{ $o->order_number }}</td><td>{{ $o->status }}</td>
            <td>${{ number_format($o->total_cents / 100, 2) }}</td><td>{{ $o->placed_at->format('Y-m-d') }}</td>
            <td>
                @if ($o->status === 'PLACED')
                    <form method="post" action="{{ route('orders.cancel', $o->order_number) }}">@csrf<button>Cancel</button></form>
                @endif
            </td>
        </tr>
    @endforeach
</table>
{{ $orders->links() }}
