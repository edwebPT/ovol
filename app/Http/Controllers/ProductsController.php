<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class ProductsController extends Controller
{
    public function list(){
        $response = null;
        $products = Product::all();

        if(!empty($products)){
            foreach($products as $product){ $response[] = new ProductResource($product); }
        }

        return response()->json([
            'products' => $response,
        ], 201);
    }
    public function show($id): JsonResponse{
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json([
            'product' => $product
        ]);
    }
    public function store(ProductRequest $request){

        $validated = $request->validated();
        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }
    public function update(ProductRequest $request, $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->update($request->validated());

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }
}
