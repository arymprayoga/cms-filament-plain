<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:products:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:products"], 300, function () {
            $products = Product::with('categories')
                ->paginate(15);

            return ProductResource::collection($products)
                ->response()
                ->setStatusCode(200);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:products"]);

        if ($request->has('categories')) {
            $product->categories()->attach($request->input('categories'));
        }

        return (new ProductResource($product->load('categories')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $domainSlug, string $product): JsonResponse
    {
        $product = Product::where('id', $product)->firstOrFail();
        $product->load('categories');

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:products"]);

        if ($request->has('categories')) {
            $product->categories()->sync($request->input('categories'));
        }

        return (new ProductResource($product->load('categories')))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:products"]);

        return response()->json(null, 204);
    }
}
