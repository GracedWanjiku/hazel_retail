<h2>Add Product</h2>
 
<form method="POST" action="/products">
    @csrf
 
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>
 
    <label>SKU:</label><br>
    <input type="text" name="sku"><br><br>
 
    <label>Price:</label><br>
    <input type="number" step="0.01" name="price"><br><br>
 
    <label>Quantity:</label><br>
    <input type="number" name="quantity_in_stock"><br><br>
 
    <button type="submit">Save Product</button>
</form>