<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    /**
     * Public: GET /api/products.
     */
    public function index()
    {
        $products = Product::where('status', 'active')->get();

        return $this->success(ProductResource::collection($products));
    }

    /**
     * Public: GET /api/products/{id}.
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->error('Product not found', [], 404);
        }

        return $this->success(new ProductResource($product));
    }

    /**
     * Admin: POST /api/products.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $product = Product::create($data);

        return $this->success(new ProductResource($product), 201);
    }

    /**
     * Admin: PUT /api/products/{id}.
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->error('Product not found', [], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required',
            'description' => 'nullable',
            'price' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|required|in:active,inactive',
        ]);

        $product->update($data);

        return $this->success(new ProductResource($product));
    }

    /**
     * Admin: DELETE /api/products/{id}.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->error('Product not found', [], 404);
        }

        $product->delete();

        return $this->success([
            'message' => 'Product deleted',
        ]);
    }
}
