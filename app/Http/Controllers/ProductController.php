<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Product;
 
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }
 
    public function create()
    {
        return view('products.create');
    }
 
    public function store(Request $request)
    {
        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'quantity_in_stock' => $request->quantity_in_stock,
        ]);
 
        return redirect('/products');
    }
}
 