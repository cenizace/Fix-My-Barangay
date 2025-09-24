<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{
    Public function index(){
        $products = Product::all();
        // Render main.blade.php for the /app route
        if (request()->route()->getName() === 'products.main') {
            return view('products.main', ['products' => $products]);
        }
        return view('products.index', ['products' => $products]);
    }

     Public function create(){

        return view ('products.create');

    }
     Public function store(Request $request){
        $data = $request->validate([
            'Problem' => 'required',
            'Address' => 'required',
            'Level' => 'required|in:green,orange,red',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

    Product::create($data);
    return redirect(route('products.main'))->with('success', 'Report Created');
    }

    Public function edit(Product $product){
        return view('products.edit', ['product' => $product]);
    }

    Public function update(Product $product, Request $request){
        $data = $request->validate([
            'Problem' => 'required',
            'Address' => 'required',
            'Level' => 'required|in:green,orange,red',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

    $product->update($data);
    return redirect(route('products.main'))->with('success', 'Report Updated');
    }
        Public function delete(Product $product){
            $product->delete();
        return redirect(route('products.main'))->with('success', 'Product Deleted'); 
}
    // Admin panel: view all reports
    public function admin() {
        $products = Product::all();
        return view('products.admin', ['products' => $products]);
    }

    // Admin: update status of a report
    public function updateStatus(Request $request, $product) {
        $data = $request->validate([
            'status' => 'required|in:pending,responding,fixed',
        ]);
        $report = Product::findOrFail($product);
        $report->status = $data['status'];
        $report->save();
        return redirect()->route('admin.panel')->with('success', 'Status updated!');
    }
}
