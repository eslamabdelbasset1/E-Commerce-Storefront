<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class WishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $wishlist = $request->user()->wishlist()->with('category')->get();
        return ProductResource::collection($wishlist);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        if (!$user->wishlist()->where('product_id', $product->id)->exists()) {
            $user->wishlist()->attach($product->id);
        }

        return response()->json([
            'message' => 'Product added to wishlist',
            'product' => new ProductResource($product->load('category'))
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $product)
    {
        $request->user()->wishlist()->detach($product->id);

        return response()->json([
            'message' => 'Product removed from wishlist',
            'product_id' => $product->id
        ]);
    }
}
