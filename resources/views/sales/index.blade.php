<h2>All Sales</h2>
 
<a href="/sales/create">Make New Sale</a>
 
<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Total</th>
    </tr>
 
    @foreach($sales as $sale)
        <tr>
            <td>{{ $sale->product->name }}</td>
            <td>{{ $sale->quantity }}</td>
            <td>{{ $sale->total_price }}</td>
        </tr>
    @endforeach
</table>