<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
 
class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->get();
        return view('sales.index', compact('sales'));
    }
 
    public function create()
    {
        $products = Product::all();
        return view('sales.create', compact('products'));
    }
 
    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
 
        $total = $product->price * $request->quantity;
 
        Sale::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $total,
        ]);
 
        // Reduce stock
        $product->quantity_in_stock -= $request->quantity;
        $product->save();
 
        return redirect('/sales');
    }
}