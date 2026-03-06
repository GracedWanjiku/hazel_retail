<h2>Make Sale</h2>
 
<form method="POST" action="/sales">
    @csrf
 
    <label>Product:</label><br>
    <select name="product_id">
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->name }} (Stock: {{ $product->quantity_in_stock }})
            </option>
        @endforeach
    </select><br><br>
 
    <label>Quantity:</label><br>
    <input type="number" name="quantity"><br><br>
 
    <button type="submit">Save Sale</button>
</form>
 