<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProdcutController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::query()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        

        $validate = $request->validate([
            'name'=>'required|string|min:3',
            'price'=>'required|numeric',
            'quantity'=>'required|integer',
            'description'=>'nullable|min:5'

        ]);

        return response()->json(Product::create($validate),201);

       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        

        $product = Product::findorfail($id);
        return response()->json([
            'status'=> 'success',
            'data'=> $product,
            200
            
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = request()->validate([
            'name'=>'required|string|min:3',
            'price'=>'required|numeric',
            'quantity'=>'required|integer',
            'description'=>'nullable|min:5'


        ]);
        $product = Product::findorfail($id);
        $product->update($validate);

        return response()->json([
            'message'=> 'updated',
            'data'=> $product,
        ]);
 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product= Product::findorfail($id);
        $product->delete();
        return response()->json([
            'message'=>'deleted'
        ]);
    }
}
