<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Filters\ProductFilter;
use Illuminate\Support\Facades\Cache;
use App\Jobs\SendProductCreatedJob;

class ProductsController
{

    public function list(Request $request, ProductFilter $filter): JsonResponse
    {
        $page = $request->get('page', 1);

        $cacheKey = 'products:list:' . md5(
                json_encode($request->all()) . "|page:$page"
            );

        $cached = Cache::tags(['products'])->remember($cacheKey, now()->addMinutes(10), function () use ($request, $filter) {

            $query = Product::query();
            $query = $filter->apply($query, $request->all());

            return $query->latest()->paginate(15)->toArray();
        });

        $collection = \App\Models\Product::hydrate($cached['data']);

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $collection,
            $cached['total'],
            $cached['per_page'],
            $cached['current_page'],
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return response()->json([
            'data' => ProductResource::collection($paginator)
        ]);
    }

    public function show($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'product' => new ProductResource($product),
        ], 200);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        SendProductCreatedJob::dispatch($product);
        Cache::tags(['products'])->flush();
        return response()->json([
            'message' => 'Product created successfully',
            'product' => new ProductResource($product),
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
        Cache::tags(['products'])->flush();
        return response()->json([
            'message' => 'Product updated successfully',
            'product' => new ProductResource($product),
        ], 200);
    }
    public function render(Request $request)
    {
        $products = Product::all();

        $html = '';

        foreach ($products as $product) {
            $html .= view('layouts.card', compact('product'))->render();
        }

        return response()->json([
            'html' => $html
        ]);
    }
}
