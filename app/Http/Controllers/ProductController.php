<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{


    public function index()
    {
        $allProducts = Product::latest()->get();
        return view("Products.index", compact("allProducts"));
    }
    public function create()
    {
        return view("Products.create");
    }
    public function store(Request $request)
    {
        $validated_data = $request->validate([
            "product_name" => ["required", "string", "max:100"],
            "product_price" => ['required', 'string', 'min:0'],
            "product_desc" => ['string', 'required']
        ]);

        Product::create($validated_data);
        return redirect()->route("Products.index")->with('success', "Prduct Added succesfully.");
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('Products.index')->with('success', 'Product successfully deleted');
    }

    public function edit(Product $product){
        
        return view("Products.edit-page", compact("product"));
    }

    public function update(Request $request, Product $product){
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:100'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_desc' => ['required', 'string'],
        ]);
         $product->update($validated);
         return redirect()->route('Products.index')->with('success', 'Product successfully updated');
    }
}
