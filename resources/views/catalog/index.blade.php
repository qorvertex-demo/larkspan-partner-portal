<h1>Catalogue</h1>
@if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ route('orders.store') }}">
    @csrf
    <table>
        <tr><th>SKU</th><th>Product</th><th>Category</th><th>List price</th><th>Quantity</th></tr>
        @foreach ($products as $p)
            <tr>
                <td>{{ $p->sku }}</td><td>{{ $p->name }}</td><td>{{ $p->category }}</td>
                <td>${{ $p->listPrice() }}</td>
                <td><input type="number" min="0" name="basket[{{ $p->sku }}]" value="{{ old('basket.' . $p->sku, 0) }}"></td>
            </tr>
        @endforeach
    </table>
    <button>Place order</button>
</form>
