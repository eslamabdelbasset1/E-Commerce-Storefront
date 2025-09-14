<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filter by category (including nested children)
        if ($request->has('category_id')) {
            $categoryId = $request->category_id;
            $categoryIds = $this->getNestedCategoryIds($categoryId);
            $query->whereIn('category_id', $categoryIds);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search by product name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);

        return ProductResource::collection($products);
    }

    public function show(Product $product)
    {
        $product->load('category');
        return new ProductResource($product);
    }

    private function getNestedCategoryIds($categoryId)
    {
        $categoryIds = [$categoryId];
        $children = DB::table('categories')->where('parent_id', $categoryId)->pluck('id');

        foreach ($children as $childId) {
            $categoryIds = array_merge($categoryIds, $this->getNestedCategoryIds($childId));
        }

        return $categoryIds;
    }
}
