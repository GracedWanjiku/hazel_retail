<h2>All Products</h2>
 
<a href="/products/create">Add New Product</a>
 
<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>SKU</th>
        <th>Price</th>
        <th>Quantity</th>
    </tr>
 
    @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->sku }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->quantity_in_stock }}</td>
        </tr>
    @endforeach
</table>